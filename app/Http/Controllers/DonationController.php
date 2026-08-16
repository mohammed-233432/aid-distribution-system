<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Inventory;
use App\Models\Organization;
use App\Models\Warehouse;
use App\Services\AuditTrail;
use App\Services\InventoryBatchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DonationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Donation::query()
            ->with(['organization', 'campaign', 'warehouse', 'createdBy', 'receivedBy'])
            ->withSum('items', 'quantity');

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($rows) use ($search) {
                $rows->where('donation_number', 'like', "%{$search}%")
                    ->orWhereHas('organization', function ($organizations) use ($search) {
                        $organizations->where('name_ar', 'like', "%{$search}%")
                            ->orWhere('name_en', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->integer('organization_id'));
        }

        if ($request->filled('campaign_id')) {
            $query->where('campaign_id', $request->integer('campaign_id'));
        }

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->integer('warehouse_id'));
        }

        if ($request->filled('donation_type')) {
            $query->where('donation_type', $request->string('donation_type')->toString());
        }

        match ($request->input('status')) {
            'draft', 'received', 'cancelled' => $query->where('status', $request->input('status')),
            'archived' => $query->onlyTrashed(),
            'all' => $query->withTrashed(),
            default => null,
        };

        $donations = $query->latest('donation_date')->latest('id')->paginate(config('aid.pagination_per_page', 8))->withQueryString();
        $stats = [
            'total' => Donation::count(),
            'draft' => Donation::where('status', 'draft')->count(),
            'received' => Donation::where('status', 'received')->count(),
            'value' => Donation::where('status', 'received')->sum('estimated_value'),
        ];

        return view('donations.index', [
            'donations' => $donations,
            'organizations' => Organization::where('is_active', true)->orderBy('name_ar')->get(['id', 'name_ar']),
            'warehouses' => Warehouse::orderBy('warehouse_name')->get(['id', 'warehouse_name']),
            'campaigns' => Campaign::whereIn('status', ['planned', 'active'])->orderBy('name')->get(['id', 'name', 'code']),
            'types' => Donation::TYPES,
            'stats' => $stats,
        ]);
    }

    public function create(Request $request): View
    {
        return view('donations.create', $this->formData(
            $request->integer('organization_id') ?: null,
            $request->integer('campaign_id') ?: null,
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateDonation($request);
        $itemRows = $this->prepareItemRows($validated);

        $donation = DB::transaction(function () use ($validated, $itemRows) {
            $donation = Donation::create($this->donationData($validated) + [
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);
            $donation->update([
                'donation_number' => ($validated['donation_number'] ?? null) ?: sprintf('DON-%s-%06d', $donation->donation_date->format('Ymd'), $donation->id),
            ]);
            $donation->items()->createMany($itemRows);

            AuditTrail::log('donation.created', $donation, [
                'organization_id' => $donation->organization_id,
                'type' => $donation->donation_type,
                'items_count' => count($itemRows),
            ]);

            return $donation;
        });

        return redirect()->route('donations.show', $donation)
            ->with('success', 'تم حفظ التبرع كمسودة. راجع الأصناف ثم اعتمد الاستلام.');
    }

    public function show(Donation $donation): View
    {
        $donation->load(['organization', 'campaign', 'warehouse', 'items.inventory', 'items.inventoryBatch', 'createdBy', 'receivedBy']);

        return view('donations.show', compact('donation'));
    }

    public function edit(Donation $donation): View
    {
        abort_unless($donation->isDraft(), 403, 'لا يمكن تعديل تبرع تم اعتماده.');
        $donation->load('items');

        return view('donations.edit', $this->formData($donation->organization_id, $donation->campaign_id) + compact('donation'));
    }

    public function update(Request $request, Donation $donation): RedirectResponse
    {
        abort_unless($donation->isDraft(), 403, 'لا يمكن تعديل تبرع تم اعتماده.');
        $validated = $this->validateDonation($request, $donation);
        $itemRows = $this->prepareItemRows($validated);

        DB::transaction(function () use ($donation, $validated, $itemRows) {
            $before = $donation->only(['organization_id', 'warehouse_id', 'donation_type', 'donation_date', 'estimated_value', 'currency']);
            $donation->update($this->donationData($validated));
            $donation->items()->delete();
            $donation->items()->createMany($itemRows);
            AuditTrail::log('donation.updated', $donation, [
                'before' => $before,
                'after' => $donation->fresh()->only(array_keys($before)),
                'items_count' => count($itemRows),
            ]);
        });

        return redirect()->route('donations.show', $donation)
            ->with('success', 'تم تحديث مسودة التبرع بنجاح.');
    }

    public function receive(Donation $donation, InventoryBatchService $batches): RedirectResponse
    {
        DB::transaction(function () use ($donation, $batches) {
            $donation = Donation::query()->lockForUpdate()->with('items')->findOrFail($donation->id);

            if (! $donation->isDraft()) {
                throw ValidationException::withMessages(['donation' => 'تم اعتماد هذا التبرع مسبقاً.']);
            }

            if ($donation->donation_type === 'in_kind' && $donation->items->isEmpty()) {
                throw ValidationException::withMessages(['donation' => 'أضف صنفاً واحداً على الأقل قبل اعتماد الاستلام.']);
            }

            if (! $donation->organization || $donation->organization->trashed() || ! $donation->organization->is_active) {
                throw ValidationException::withMessages(['donation' => 'الجهة المرتبطة غير نشطة. أعد تفعيلها قبل اعتماد الاستلام.']);
            }

            $donation->update([
                'status' => 'received',
                'received_by' => auth()->id(),
                'received_at' => now(),
            ]);

            foreach ($donation->items as $item) {
                $inventory = Inventory::query()->lockForUpdate()->find($item->inventory_id);

                if (! $inventory || $inventory->warehouse_id !== $donation->warehouse_id) {
                    throw ValidationException::withMessages(['donation' => "تعذر اعتماد الصنف {$item->item_name} لأنه غير مرتبط بالمخزن المحدد."]);
                }

                $batch = $batches->recordIncoming(
                    $inventory,
                    $item->quantity,
                    $donation,
                    $item->batch_number ?: "{$donation->donation_number}-{$item->id}",
                    $item->expiry_date,
                    "دفعة واردة من التبرع {$donation->donation_number}",
                );
                $item->update(['inventory_batch_id' => $batch?->id]);
                $inventory->increment('quantity', $item->quantity);
                $inventory->refresh();
                AuditTrail::stock(
                    $inventory,
                    'donation_received',
                    $item->quantity,
                    $donation,
                    "استلام التبرع {$donation->donation_number} من {$donation->organization->name_ar}"
                );
            }

            AuditTrail::log('donation.received', $donation, [
                'donation_number' => $donation->donation_number,
                'items_count' => $donation->items->count(),
                'total_quantity' => $donation->items->sum('quantity'),
            ]);
        });

        return redirect()->route('donations.show', $donation)
            ->with('success', 'تم اعتماد الاستلام وإضافة الكميات إلى المخزون.');
    }

    public function destroy(Donation $donation): RedirectResponse
    {
        abort_unless($donation->isDraft(), 403, 'لا يمكن أرشفة تبرع تم اعتماده.');
        $donation->delete();
        AuditTrail::log('donation.archived', $donation, ['donation_number' => $donation->donation_number]);

        return redirect()->route('donations.index')->with('success', 'تمت أرشفة مسودة التبرع.');
    }

    public function restore(int $donation): RedirectResponse
    {
        $donation = Donation::withTrashed()->findOrFail($donation);
        $donation->restore();
        AuditTrail::log('donation.restored', $donation, ['donation_number' => $donation->donation_number]);

        return redirect()->route('donations.show', $donation)->with('success', 'تمت استعادة التبرع.');
    }

    private function formData(?int $selectedOrganizationId = null, ?int $selectedCampaignId = null): array
    {
        return [
            'organizations' => Organization::where('is_active', true)->orderBy('name_ar')->get(['id', 'name_ar', 'name_en']),
            'warehouses' => Warehouse::orderBy('warehouse_name')->get(['id', 'warehouse_name']),
            'inventories' => Inventory::with('warehouse')->orderBy('item_name')->get(),
            'campaigns' => Campaign::whereIn('status', ['planned', 'active'])->orderBy('name')->get(['id', 'name', 'code']),
            'types' => Donation::TYPES,
            'currencies' => Donation::CURRENCIES,
            'selectedOrganizationId' => $selectedOrganizationId,
            'selectedCampaignId' => $selectedCampaignId,
        ];
    }

    private function validateDonation(Request $request, ?Donation $donation = null): array
    {
        $validated = $request->validate([
            'organization_id' => ['required', Rule::exists('organizations', 'id')->whereNull('deleted_at')],
            'campaign_id' => ['nullable', Rule::exists('campaigns', 'id')->whereNull('deleted_at')->whereIn('status', ['planned', 'active'])],
            'warehouse_id' => ['nullable', 'required_if:donation_type,in_kind', 'exists:warehouses,id'],
            'donation_number' => ['nullable', 'string', 'max:100', Rule::unique('donations', 'donation_number')->ignore($donation)],
            'donation_type' => ['required', Rule::in(array_keys(Donation::TYPES))],
            'donation_date' => ['required', 'date'],
            'estimated_value' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'currency' => ['required', Rule::in(Donation::CURRENCIES)],
            'notes' => ['nullable', 'string', 'max:3000'],
            'items' => ['nullable', 'required_if:donation_type,in_kind', 'array', 'min:1'],
            'items.*.inventory_id' => ['required_if:donation_type,in_kind', 'nullable', 'integer', 'distinct', 'exists:inventories,id'],
            'items.*.quantity' => ['required_if:donation_type,in_kind', 'nullable', 'integer', 'min:1', 'max:1000000000'],
            'items.*.unit_value' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'items.*.batch_number' => ['nullable', 'string', 'max:255'],
            'items.*.expiry_date' => ['nullable', 'date'],
            'items.*.notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['donation_type'] === 'in_kind') {
            $inventoryIds = collect($validated['items'])->pluck('inventory_id')->filter()->map(fn ($id) => (int) $id);
            $validCount = Inventory::whereIn('id', $inventoryIds)
                ->where('warehouse_id', (int) $validated['warehouse_id'])
                ->count();

            if ($validCount !== $inventoryIds->count()) {
                throw ValidationException::withMessages(['items' => 'جميع الأصناف يجب أن تكون مرتبطة بالمخزن المحدد.']);
            }
        }

        return $validated;
    }

    private function donationData(array $validated): array
    {
        $data = Arr::only($validated, [
            'organization_id', 'campaign_id', 'warehouse_id', 'donation_number', 'donation_type',
            'donation_date', 'estimated_value', 'currency', 'notes',
        ]);

        if ($validated['donation_type'] !== 'in_kind') {
            $data['warehouse_id'] = null;
        }

        return $data;
    }

    private function prepareItemRows(array $validated): array
    {
        if ($validated['donation_type'] !== 'in_kind') {
            return [];
        }

        $inventories = Inventory::whereIn('id', collect($validated['items'])->pluck('inventory_id'))
            ->get()
            ->keyBy('id');

        return collect($validated['items'])->map(function (array $row) use ($inventories) {
            $inventory = $inventories->get((int) $row['inventory_id']);

            return [
                'inventory_id' => $inventory->id,
                'item_name' => $inventory->item_name,
                'quantity' => (int) $row['quantity'],
                'unit_value' => $row['unit_value'] ?? null,
                'batch_number' => $row['batch_number'] ?? null,
                'expiry_date' => $row['expiry_date'] ?? null,
                'notes' => $row['notes'] ?? null,
            ];
        })->all();
    }
}
