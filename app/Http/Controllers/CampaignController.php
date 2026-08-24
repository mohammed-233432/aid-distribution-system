<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\DonationItem;
use App\Models\Organization;
use App\Models\User;
use App\Services\AuditTrail;
use App\Support\ListReturn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CampaignController extends Controller
{
    public function index(Request $request): View
    {
        $query = Campaign::query()
            ->with(['organizations:id,name_ar', 'manager:id,name'])
            ->withCount([
                'donations',
                'donations as donation_history_count' => fn ($donations) => $donations->withTrashed(),
                'distributions',
            ]);

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($rows) use ($search) {
                $rows->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('organization_id')) {
            $query->whereHas('organizations', fn ($organizations) => $organizations
                ->where('organizations.id', $request->integer('organization_id')));
        }

        match ($request->input('status')) {
            'planned', 'active', 'completed', 'suspended' => $query->where('status', $request->input('status')),
            'archived' => $query->onlyTrashed(),
            'all' => $query->withTrashed(),
            default => null,
        };

        $campaigns = $query->latest('start_date')->latest('id')->paginate(config('aid.pagination_per_page', 8))->withQueryString();

        return view('campaigns.index', [
            'campaigns' => $campaigns,
            'organizations' => Organization::where('is_active', true)->orderBy('name_ar')->get(['id', 'name_ar']),
            'statuses' => Campaign::STATUSES,
            'stats' => [
                'total' => Campaign::count(),
                'active' => Campaign::where('status', 'active')->count(),
                'planned' => Campaign::where('status', 'planned')->count(),
                'completed' => Campaign::where('status', 'completed')->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('campaigns.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCampaign($request);

        $campaign = DB::transaction(function () use ($validated) {
            $campaign = Campaign::create($this->campaignData($validated) + ['created_by' => auth()->id()]);
            $campaign->update([
                'code' => ($validated['code'] ?? null) ?: sprintf('CMP-%s-%06d', now()->format('Y'), $campaign->id),
            ]);
            $this->syncOrganizations($campaign, $validated['organization_ids'] ?? []);
            AuditTrail::log('campaign.created', $campaign, [
                'code' => $campaign->code,
                'status' => $campaign->status,
                'organizations' => $validated['organization_ids'] ?? [],
            ]);

            return $campaign;
        });

        return redirect()->route('campaigns.show', $campaign)
            ->with('success', 'تم إنشاء الحملة وربط الجهات الداعمة بها بنجاح.');
    }

    public function show(Campaign $campaign): View
    {
        $campaign->load([
            'organizations', 'manager', 'createdBy',
            'donations' => fn ($query) => $query->with('organization')->latest('donation_date')->limit(6),
            'distributions' => fn ($query) => $query->with(['family', 'item', 'user'])->latest('distribution_date')->limit(6),
        ]);

        $familiesReached = $campaign->distributions()->completed()->distinct()->count('family_id');
        $stats = [
            'received_value' => $campaign->donations()
                ->where('status', 'received')
                ->where('currency', $campaign->currency)
                ->sum('estimated_value'),
            'received_units' => DonationItem::whereHas('donation', fn ($donations) => $donations
                ->where('campaign_id', $campaign->id)
                ->where('status', 'received'))
                ->sum('quantity'),
            'distributed_units' => $campaign->distributions()->completed()->sum('quantity_distributed'),
            'families_reached' => $familiesReached,
            'progress' => $campaign->target_families
                ? min(100, (int) round(($familiesReached / $campaign->target_families) * 100))
                : null,
        ];

        return view('campaigns.show', compact('campaign', 'stats'));
    }

    public function edit(Campaign $campaign): View
    {
        $campaign->load('organizations:id');

        return view('campaigns.edit', $this->formData() + compact('campaign'));
    }

    public function update(Request $request, Campaign $campaign): RedirectResponse
    {
        $validated = $this->validateCampaign($request, $campaign);
        $before = $campaign->only([
            'code', 'name', 'start_date', 'end_date', 'status', 'target_families',
            'budget', 'currency', 'location', 'manager_id',
        ]);

        DB::transaction(function () use ($campaign, $validated, $before) {
            $campaign->update($this->campaignData($validated));
            $this->syncOrganizations($campaign, $validated['organization_ids'] ?? []);
            AuditTrail::log('campaign.updated', $campaign, [
                'before' => $before,
                'after' => $campaign->fresh()->only(array_keys($before)),
                'organizations' => $validated['organization_ids'] ?? [],
            ]);
        });

        return redirect()->route('campaigns.show', $campaign)
            ->with('success', 'تم تحديث بيانات الحملة بنجاح.');
    }

    public function destroy(Request $request, Campaign $campaign): RedirectResponse
    {
        $hasHistory = $campaign->donations()->withTrashed()->exists()
            || $campaign->distributions()->exists();

        if (! $hasHistory) {
            $code = $campaign->code;
            $campaign->forceDelete();
            AuditTrail::log('campaign.deleted', null, ['code' => $code]);

            return redirect()->to(ListReturn::url($request, 'campaigns.index'))
                ->with('success', 'تم حذف الحملة غير المستخدمة نهائيًا.');
        }

        $campaign->delete();
        AuditTrail::log('campaign.archived', $campaign, ['code' => $campaign->code]);

        return redirect()->to(ListReturn::url($request, 'campaigns.index'))
            ->with('success', 'تمت أرشفة الحملة مع الاحتفاظ بجميع التبرعات والتوزيعات المرتبطة بها.')
            ->with('success_actions', [
                ['label' => 'عرض المؤرشفة', 'url' => route('campaigns.index', ['status' => 'archived'])],
            ]);
    }

    public function restore(Request $request, int $campaign): RedirectResponse
    {
        $campaign = Campaign::onlyTrashed()->findOrFail($campaign);
        $campaign->restore();
        AuditTrail::log('campaign.restored', $campaign, ['code' => $campaign->code]);

        return redirect()->to(ListReturn::url($request, 'campaigns.index', ['status' => 'archived']))
            ->with('success', 'تمت استعادة الحملة بنجاح وأصبحت ضمن الحملات النشطة.')
            ->with('success_actions', [
                ['label' => 'عرض الحملة', 'url' => route('campaigns.show', $campaign)],
                ['label' => 'الانتقال إلى النشطة', 'url' => route('campaigns.index')],
            ]);
    }

    private function formData(): array
    {
        return [
            'organizations' => Organization::where('is_active', true)->orderBy('name_ar')->get(['id', 'name_ar', 'name_en']),
            'managers' => User::where('is_active', true)->whereIn('role', ['Manager', 'Storekeeper'])->orderBy('name')->get(['id', 'name', 'role']),
            'statuses' => Campaign::STATUSES,
            'currencies' => Campaign::CURRENCIES,
        ];
    }

    private function validateCampaign(Request $request, ?Campaign $campaign = null): array
    {
        return $request->validate([
            'code' => ['nullable', 'string', 'max:100', Rule::unique('campaigns', 'code')->ignore($campaign)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(array_keys(Campaign::STATUSES))],
            'target_families' => ['nullable', 'integer', 'min:1', 'max:1000000000'],
            'budget' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'currency' => ['required', Rule::in(Campaign::CURRENCIES)],
            'location' => ['nullable', 'string', 'max:255'],
            'manager_id' => ['nullable', 'exists:users,id'],
            'organization_ids' => ['nullable', 'array'],
            'organization_ids.*' => ['integer', 'distinct', Rule::exists('organizations', 'id')->whereNull('deleted_at')],
            'notes' => ['nullable', 'string', 'max:3000'],
        ]);
    }

    private function campaignData(array $validated): array
    {
        return Arr::only($validated, [
            'code', 'name', 'description', 'start_date', 'end_date', 'status',
            'target_families', 'budget', 'currency', 'location', 'manager_id', 'notes',
        ]);
    }

    private function syncOrganizations(Campaign $campaign, array $organizationIds): void
    {
        $campaign->organizations()->sync(collect($organizationIds)->mapWithKeys(fn ($id) => [
            $id => ['role' => 'funder'],
        ])->all());
    }
}
