<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Inventory::with('warehouse')->latest();

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('search')) {
            $query->where('item_name', 'like', '%'.$request->search.'%');
        }

        $inventories = $query->paginate(10)->withQueryString();
        $warehouses = Warehouse::orderBy('warehouse_name')->get();

        return view('inventories.index', compact('inventories', 'warehouses'));
    }

    public function create(): View
    {
        $warehouses = Warehouse::orderBy('warehouse_name')->get();

        return view('inventories.create', compact('warehouses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'expiry_date' => 'nullable|date',
            'warehouse_id' => 'required|exists:warehouses,id',
        ]);

        Inventory::create($validated);

        return redirect()->route('inventories.index')
            ->with('success', 'تم إضافة الصنف للمخزون بنجاح.');
    }

    public function edit(Inventory $inventory): View
    {
        $warehouses = Warehouse::orderBy('warehouse_name')->get();

        return view('inventories.edit', compact('inventory', 'warehouses'));
    }

    public function update(Request $request, Inventory $inventory): RedirectResponse
    {
        $validated = $request->validate([
            'item_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'expiry_date' => 'nullable|date',
            'warehouse_id' => 'required|exists:warehouses,id',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventories.index')
            ->with('success', 'تم تحديث الصنف بنجاح.');
    }

    public function destroy(Inventory $inventory): RedirectResponse
    {
        $inventory->delete();

        return redirect()->route('inventories.index')
            ->with('success', 'تم حذف الصنف بنجاح.');
    }
}
