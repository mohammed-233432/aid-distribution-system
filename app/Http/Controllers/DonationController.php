<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Donation;
use App\Models\Inventory;
use App\Models\InventoryBatch;
use App\Models\Organization;
use App\Models\Warehouse;
use App\Services\AuditTrail;
use App\Support\ListReturn;
use App\Services\InventoryBatchService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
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
            'warehouses' => Warehouse::active()->orderBy('warehouse_name')->get(['id', 'warehouse_name']),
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
        $donation->load(['organization', 'campaign', 'warehouse', 'items.inventory', 'items.inventoryBatch', 'createdBy', 'receivedBy', 'canceller']);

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

            $this->linkWarehouseSponsor($donation);
        });

        return redirect()->route('donations.show', $donation)
            ->with('success', 'تم اعتماد الاستلام وإضافة الكميات إلى المخزون.');
    }

    public function destroy(Request $request, Donation $donation): RedirectResponse
    {
        abort_unless($donation->isDraft(), 403, 'لا يمكن حذف تبرع تم اعتماده؛ استخدم الإلغاء مع تسجيل السبب.');
        $number = $donation->donation_number;
        $donation->forceDelete();
        AuditTrail::log('donation.deleted', null, ['donation_number' => $number]);

        return redirect()->to(ListReturn::url($request, 'donations.index'))->with('success', 'تم حذف مسودة التبرع نهائيًا.');
    }

    public function cancel(Request $request, Donation $donation): RedirectResponse
    {
        $validated = $request->validate([
            'cancellation_reason' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        try {
            DB::transaction(function () use ($request, $donation, $validated) {
                $donation = Donation::query()->lockForUpdate()->with('items')->findOrFail($donation->id);
                if (! $donation->isReceived()) {
                    throw ValidationException::withMessages(['donation' => 'يمكن إلغاء التبرع المستلم فقط.']);
                }

                $reversals = [];
                foreach ($donation->items as $item) {
                    $inventory = Inventory::withTrashed()->lockForUpdate()->find($item->inventory_id);
                    $batch = InventoryBatch::query()->lockForUpdate()->find($item->inventory_batch_id);
                    if (! $inventory || ! $batch || $batch->inventory_id !== $inventory->id
                        || $batch->quantity_remaining < $item->quantity || $inventory->quantity < $item->quantity) {
                        throw ValidationException::withMessages([
                            'donation' => "لا يمكن إلغاء التبرع لأن جزءًا من دفعة {$item->item_name} استُخدم أو نُقل. عالج الحركات اللاحقة أولًا.",
                        ]);
                    }
                    $reversals[] = [$item, $inventory, $batch];
                }

                foreach ($reversals as [$item, $inventory, $batch]) {
                    $batch->decrement('quantity_remaining', $item->quantity);
                    if ($batch->fresh()->quantity_remaining === 0) {
                        $batch->update(['status' => 'depleted']);
                    }
                    $inventory->decrement('quantity', $item->quantity);
                    $nextExpiry = InventoryBatch::query()->where('inventory_id', $inventory->id)
                        ->available()->whereNotNull('expiry_date')->min('expiry_date');
                    $inventory->forceFill(['expiry_date' => $nextExpiry])->saveQuietly();
                    $inventory->refresh();
                    AuditTrail::stock($inventory, 'donation_cancelled', -$item->quantity, $donation, 'إلغاء تبرع مستلم وإزالة رصيده');
                }

                $donation->update([
                    'status' => 'cancelled',
                    'cancelled_by' => $request->user()->id,
                    'cancelled_at' => now(),
                    'cancellation_reason' => $validated['cancellation_reason'],
                ]);
                AuditTrail::log('donation.cancelled', $donation, [
                    'donation_number' => $donation->donation_number,
                    'reason' => $validated['cancellation_reason'],
                ]);
            });
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        Cache::forget('dashboard.stats');
        Cache::forget('alert-center.navigation-summary');

        return redirect()->route('donations.show', $donation)
            ->with('success', 'تم إلغاء التبرع وحفظ السبب وعكس رصيده المتاح بأمان.');
    }

    public function restore(Request $request, int $donation): RedirectResponse
    {
        $donation = Donation::withTrashed()->findOrFail($donation);
        $donation->restore();
        AuditTrail::log('donation.restored', $donation, ['donation_number' => $donation->donation_number]);

        return redirect()->to(ListReturn::url($request, 'donations.index', ['status' => 'archived']))
            ->with('success', 'تمت استعادة التبرع وأصبح ظاهرًا ضمن السجلات الحالية.')
            ->with('success_actions', [
                ['label' => 'عرض التبرع', 'url' => route('donations.show', $donation)],
                ['label' => 'الانتقال إلى الحالية', 'url' => route('donations.index')],
            ]);
    }

    /**
     * When a voucher/coupon-support organization's donation is received for a
     * warehouse, tag that warehouse as sponsored by the organization so it shows
     * up on the warehouse screen. Runs automatically — no manual field to set.
     */
    private function linkWarehouseSponsor(Donation $donation): void
    {
        if (! $donation->warehouse_id || ! $donation->organization?->supportsVouchers()) {
            return;
        }

        $warehouse = Warehouse::active()->lockForUpdate()->find($donation->warehouse_id);
        if (! $warehouse || $warehouse->sponsor_organization_id === $donation->organization_id) {
            return;
        }

        $before = $warehouse->sponsor_organization_id;
        $warehouse->update(['sponsor_organization_id' => $donation->organization_id]);
        AuditTrail::log('warehouse.sponsor_linked', $warehouse, [
            'before_sponsor_organization_id' => $before,
            'sponsor_organization_id' => $donation->organization_id,
            'via_donation' => $donation->donation_number,
        ]);
    }

    private function formData(?int $selectedOrganizationId = null, ?int $selectedCampaignId = null): array
    {
        return [
            'organizations' => Organization::where('is_active', true)->orderBy('name_ar')->get(['id', 'name_ar', 'name_en', 'support_type']),
            'warehouses' => Warehouse::active()->orderBy('warehouse_name')->get(['id', 'warehouse_name']),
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
            'warehouse_id' => ['nullable', 'required_if:donation_type,in_kind', Rule::exists('warehouses', 'id')->whereNull('archived_at')],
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

        // A warehouse link only makes sense for donations that touch stock (in_kind),
        // or for a voucher/coupon-support organization earmarking a warehouse — cash
        // support from a plain financial organization has nothing to attach it to.
        $organization = Organization::find($validated['organization_id']);
        $keepsWarehouse = $validated['donation_type'] === 'in_kind' || $organization?->supportsVouchers();

        if (! $keepsWarehouse) {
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
