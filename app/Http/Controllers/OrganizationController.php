<?php

namespace App\Http\Controllers;

use App\Models\DonationItem;
use App\Models\Organization;
use App\Services\AuditTrail;
use App\Support\ListReturn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Organization::query()->with('primaryContact')->withCount([
            'contacts',
            'donations',
            'donations as donation_history_count' => fn ($donations) => $donations->withTrashed(),
            'campaigns',
            'sponsoredWarehouses',
        ]);

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($rows) use ($search) {
                $rows->where('name_ar', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%")
                    ->orWhere('registration_number', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type')->toString());
        }

        match ($request->input('status')) {
            'active' => $query->where('is_active', true),
            'inactive' => $query->where('is_active', false),
            'archived' => $query->onlyTrashed(),
            'all' => $query->withTrashed(),
            default => null,
        };

        $organizations = $query->latest()->paginate(config('aid.pagination_per_page', 8))->withQueryString();
        $stats = [
            'total' => Organization::count(),
            'active' => Organization::where('is_active', true)->count(),
            'donors' => Organization::where('type', 'donor')->count(),
            'archived' => Organization::onlyTrashed()->count(),
        ];

        return view('organizations.index', [
            'organizations' => $organizations,
            'types' => Organization::TYPES,
            'stats' => $stats,
        ]);
    }

    public function create(): View
    {
        return view('organizations.create', ['types' => Organization::TYPES, 'supportTypes' => Organization::SUPPORT_TYPES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateOrganization($request);

        $organization = DB::transaction(function () use ($validated) {
            $organization = Organization::create($this->organizationData($validated) + [
                'created_by' => auth()->id(),
            ]);

            $this->syncPrimaryContact($organization, $validated);
            AuditTrail::log('organization.created', $organization, [
                'name' => $organization->name_ar,
                'type' => $organization->type,
            ]);

            return $organization;
        });

        return redirect()->route('organizations.show', $organization)
            ->with('success', 'تمت إضافة الجهة بنجاح.');
    }

    public function show(Organization $organization): View
    {
        $organization->load([
            'contacts',
            'createdBy',
            'donations' => fn ($query) => $query->with('warehouse')->latest('donation_date')->limit(6),
            'campaigns' => fn ($query) => $query->latest('start_date')->limit(6),
            'sponsoredWarehouses',
        ]);
        $donationStats = [
            'count' => $organization->donations()->count(),
            'received' => $organization->donations()->where('status', 'received')->count(),
            'value' => $organization->donations()->where('status', 'received')->sum('estimated_value'),
            'quantity' => DonationItem::whereHas('donation', fn ($query) => $query
                ->where('organization_id', $organization->id)
                ->where('status', 'received'))
                ->sum('quantity'),
        ];

        return view('organizations.show', compact('organization', 'donationStats'));
    }

    public function edit(Organization $organization): View
    {
        $organization->load('primaryContact');

        return view('organizations.edit', [
            'organization' => $organization,
            'primaryContact' => $organization->primaryContact,
            'types' => Organization::TYPES,
            'supportTypes' => Organization::SUPPORT_TYPES,
        ]);
    }

    public function update(Request $request, Organization $organization): RedirectResponse
    {
        $validated = $this->validateOrganization($request, $organization);
        $before = $organization->only([
            'name_ar', 'name_en', 'type', 'support_type', 'registration_number', 'country',
            'phone', 'email', 'website', 'address', 'notes', 'is_active',
        ]);

        DB::transaction(function () use ($organization, $validated, $before) {
            $organization->update($this->organizationData($validated));
            $this->syncPrimaryContact($organization, $validated);
            AuditTrail::log('organization.updated', $organization, [
                'before' => $before,
                'after' => $organization->fresh()->only(array_keys($before)),
            ]);
        });

        return redirect()->route('organizations.show', $organization)
            ->with('success', 'تم تحديث بيانات الجهة بنجاح.');
    }

    public function destroy(Request $request, Organization $organization): RedirectResponse
    {
        $hasHistory = $organization->donations()->withTrashed()->exists()
            || $organization->campaigns()->exists()
            || $organization->sponsoredWarehouses()->exists();

        if (! $hasHistory) {
            $name = $organization->name_ar;
            $organization->forceDelete();
            AuditTrail::log('organization.deleted', null, ['name' => $name]);

            return redirect()->to(ListReturn::url($request, 'organizations.index'))
                ->with('success', 'تم حذف الجهة غير المستخدمة نهائيًا.');
        }

        $organization->delete();
        AuditTrail::log('organization.archived', $organization, ['name' => $organization->name_ar]);

        return redirect()->to(ListReturn::url($request, 'organizations.index'))
            ->with('success', 'تمت أرشفة الجهة مع الاحتفاظ بسجلها.')
            ->with('success_actions', [
                ['label' => 'عرض المؤرشفة', 'url' => route('organizations.index', ['status' => 'archived'])],
            ]);
    }

    public function restore(Request $request, int $organization): RedirectResponse
    {
        $organization = Organization::onlyTrashed()->findOrFail($organization);
        $organization->restore();
        AuditTrail::log('organization.restored', $organization, ['name' => $organization->name_ar]);

        return redirect()->to(ListReturn::url($request, 'organizations.index', ['status' => 'archived']))
            ->with('success', 'تمت استعادة الجهة بنجاح وأصبحت ضمن الجهات الحالية.')
            ->with('success_actions', [
                ['label' => 'عرض الجهة', 'url' => route('organizations.show', $organization)],
                ['label' => 'الانتقال إلى الحالية', 'url' => route('organizations.index')],
            ]);
    }

    private function validateOrganization(Request $request, ?Organization $organization = null): array
    {
        return $request->validate([
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_keys(Organization::TYPES))],
            'support_type' => ['required', Rule::in(array_keys(Organization::SUPPORT_TYPES))],
            'registration_number' => [
                'nullable', 'string', 'max:100',
                Rule::unique('organizations', 'registration_number')->ignore($organization),
            ],
            'country' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url:http,https', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['required', 'boolean'],
            'contact_name' => ['nullable', 'string', 'max:255'],
            'contact_job_title' => ['nullable', 'string', 'max:150'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_notes' => ['nullable', 'string', 'max:1000'],
        ]);
    }

    private function organizationData(array $validated): array
    {
        return Arr::only($validated, [
            'name_ar', 'name_en', 'type', 'support_type', 'registration_number', 'country',
            'phone', 'email', 'website', 'address', 'notes', 'is_active',
        ]);
    }

    private function syncPrimaryContact(Organization $organization, array $validated): void
    {
        $primary = $organization->primaryContact()->first();

        if (blank($validated['contact_name'] ?? null)) {
            $primary?->delete();

            return;
        }

        $contactData = [
            'name' => $validated['contact_name'],
            'job_title' => $validated['contact_job_title'] ?? null,
            'phone' => $validated['contact_phone'] ?? null,
            'email' => $validated['contact_email'] ?? null,
            'notes' => $validated['contact_notes'] ?? null,
            'is_primary' => true,
        ];

        if ($primary) {
            $primary->update($contactData);
        } else {
            $organization->contacts()->create($contactData);
        }
    }
}
