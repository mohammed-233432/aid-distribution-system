<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Services\AuditTrail;
use App\Support\ListReturn;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class FamilyController extends Controller
{
    public function index(Request $request): View
    {
        $showArchived = $request->string('status')->toString() === 'archived';
        $query = Family::query()
            ->when($showArchived, fn ($families) => $families->onlyTrashed())
            ->withCount([
                'distributions' => fn ($distributions) => $distributions->completed(),
                'distributions as distribution_history_count',
            ]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('family_name', 'like', "%{$search}%")
                    ->orWhere('qr_code', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $families = $query->latest()->paginate(config('aid.pagination_per_page', 8))->withQueryString();

        $archivedCount = Family::onlyTrashed()->count();

        return view('families.index', compact('families', 'archivedCount', 'showArchived'));
    }

    public function create(): View
    {
        return view('families.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'family_name' => 'required|string|max:255',
            'members_count' => 'required|integer|min:1',
            'address' => 'nullable|string|max:255',
            'special_needs' => 'nullable|string|max:255',
            'qr_code' => 'nullable|string|max:255|unique:families,qr_code',
        ]);

        Family::create($validated);

        return redirect()->route('families.index')
            ->with('success', 'تم تسجيل العائلة بنجاح.');
    }

    public function show(int $family): View
    {
        $family = Family::withTrashed()->findOrFail($family);
        $family->load(['distributions.item.warehouse', 'distributions.user']);

        return view('families.show', compact('family'));
    }

    public function qr(int $family): View
    {
        $family = Family::withTrashed()->findOrFail($family);

        return view('families.qr', compact('family'));
    }

    public function edit(Family $family): View
    {
        return view('families.edit', compact('family'));
    }

    public function update(Request $request, Family $family): RedirectResponse
    {
        $validated = $request->validate([
            'family_name' => 'required|string|max:255',
            'members_count' => 'required|integer|min:1',
            'address' => 'nullable|string|max:255',
            'special_needs' => 'nullable|string|max:255',
            'qr_code' => 'nullable|string|max:255|unique:families,qr_code,'.$family->id,
        ]);

        $family->update($validated);

        return redirect()->route('families.index')
            ->with('success', 'تم تحديث بيانات العائلة بنجاح.');
    }

    public function destroy(Request $request, Family $family): RedirectResponse
    {
        if ($family->distributions()->exists()) {
            $family->delete();
            AuditTrail::log('family.archived', $family, ['family_name' => $family->family_name]);
            Cache::forget('dashboard.stats');
            Cache::forget('alert-center.navigation-summary');

            return redirect()->to(ListReturn::url($request, 'families.index'))
                ->with('success', 'تمت أرشفة العائلة مع الاحتفاظ بسجل توزيعاتها. لن تظهر في عمليات التوزيع الجديدة.')
                ->with('success_actions', [
                    ['label' => 'عرض المؤرشفة', 'url' => route('families.index', ['status' => 'archived'])],
                ]);
        }

        $family->forceDelete();
        AuditTrail::log('family.deleted', $family, ['family_name' => $family->family_name]);
        Cache::forget('dashboard.stats');

        return redirect()->to(ListReturn::url($request, 'families.index'))
            ->with('success', 'تم حذف العائلة غير المستخدمة نهائيًا.');
    }

    public function restore(Request $request, int $family): RedirectResponse
    {
        $family = Family::onlyTrashed()->findOrFail($family);
        $family->restore();
        AuditTrail::log('family.restored', $family, ['family_name' => $family->family_name]);
        Cache::forget('dashboard.stats');
        Cache::forget('alert-center.navigation-summary');

        return redirect()->to(ListReturn::url($request, 'families.index', ['status' => 'archived']))
            ->with('success', 'تمت استعادة العائلة وأصبحت متاحة للتوزيعات الجديدة.')
            ->with('success_actions', [
                ['label' => 'عرض العائلة', 'url' => route('families.show', $family)],
                ['label' => 'الانتقال إلى النشطة', 'url' => route('families.index')],
            ]);
    }
}
