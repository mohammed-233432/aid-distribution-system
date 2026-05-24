<?php

namespace App\Http\Controllers;

use App\Models\Distribution;
use App\Models\Family;
use App\Models\Inventory;
use App\Services\AidRules;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DistributionController extends Controller
{
    public function index(): View
    {
        $distributions = Distribution::with(['family', 'item.warehouse', 'user'])
            ->latest()
            ->paginate(10);

        return view('distributions.index', compact('distributions'));
    }

    public function create(Request $request): View
    {
        $families = Family::orderBy('family_name')->get();
        $items = Inventory::with('warehouse')->where('quantity', '>', 0)->orderBy('item_name')->get();

        $selectedFamilyId = old('family_id', $request->query('family_id'));
        $qrLookupMessage = null;

        if ($request->filled('qr_code')) {
            $family = Family::where('qr_code', $request->qr_code)->first();
            if ($family) {
                $selectedFamilyId = $family->id;
                $qrLookupMessage = "تم العثور على العائلة: {$family->family_name}";
            } else {
                $qrLookupMessage = 'لم يُعثر على عائلة بهذا الرمز.';
            }
        }

        return view('distributions.create', compact(
            'families',
            'items',
            'selectedFamilyId',
            'qrLookupMessage'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'family_id' => 'required|exists:families,id',
            'item_id' => 'required|exists:inventories,id',
            'quantity_distributed' => 'required|integer|min:1',
            'distribution_date' => 'required|date',
        ]);

        $family = Family::findOrFail($validated['family_id']);
        $limitMessage = AidRules::monthlyLimitMessage($family, Carbon::parse($validated['distribution_date']));

        if ($limitMessage) {
            return back()->withInput()->with('error', $limitMessage);
        }

        try {
            DB::transaction(function () use ($validated) {
                $inventory = Inventory::lockForUpdate()->findOrFail($validated['item_id']);

                if ($inventory->quantity < $validated['quantity_distributed']) {
                    throw new \RuntimeException('الكمية المطلوبة أكبر من المتوفر في المخزون.');
                }

                Distribution::create([
                    ...$validated,
                    'user_id' => auth()->id(),
                ]);

                $inventory->decrement('quantity', $validated['quantity_distributed']);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('distributions.index')
            ->with('success', 'تم تسجيل التوزيع وخصم الكمية من المخزون.');
    }

    public function destroy(Distribution $distribution): RedirectResponse
    {
        DB::transaction(function () use ($distribution) {
            $inventory = Inventory::lockForUpdate()->find($distribution->item_id);
            if ($inventory) {
                $inventory->increment('quantity', $distribution->quantity_distributed);
            }
            $distribution->delete();
        });

        return redirect()->route('distributions.index')
            ->with('success', 'تم إلغاء التوزيع وإرجاع الكمية للمخزون.');
    }
}
