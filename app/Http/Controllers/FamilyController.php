<?php

namespace App\Http\Controllers;

use App\Models\Family;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FamilyController extends Controller
{
    public function index(Request $request): View
    {
        $now = now();

        $query = Family::withCount('distributions')
            ->withCount(['distributions as distributions_this_month_count' => function ($q) use ($now) {
                $q->whereYear('distribution_date', $now->year)
                    ->whereMonth('distribution_date', $now->month);
            }])
            ->withMax('distributions', 'distribution_date')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('family_name', 'like', "%{$search}%")
                    ->orWhere('qr_code', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        $families = $query->paginate(10)->withQueryString();

        return view('families.index', compact('families'));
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

    public function show(Family $family): View
    {
        $family->load(['distributions.item.warehouse', 'distributions.user']);

        $now = now();
        $receivedThisMonth = $family->distributions->contains(
            fn ($distribution) => $distribution->distribution_date->isSameMonth($now)
        );
        $lastDistributionDate = $family->distributions->max('distribution_date');

        return view('families.show', compact('family', 'receivedThisMonth', 'lastDistributionDate'));
    }

    public function qr(Family $family): View
    {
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

    public function destroy(Family $family): RedirectResponse
    {
        $family->delete();

        return redirect()->route('families.index')
            ->with('success', 'تم حذف العائلة بنجاح.');
    }
}
