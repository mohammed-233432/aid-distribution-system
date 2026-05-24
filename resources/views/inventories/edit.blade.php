@extends('layouts.app')

@section('title', 'تعديل صنف')

@section('content')
    <div class="max-w-lg">
        <form action="{{ route('inventories.update', $inventory) }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">اسم الصنف *</label>
                <input type="text" name="item_name" value="{{ old('item_name', $inventory->item_name) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">المخزن *</label>
                <select name="warehouse_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach ($warehouses as $w)
                        <option value="{{ $w->id }}" @selected(old('warehouse_id', $inventory->warehouse_id) == $w->id)>{{ $w->warehouse_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">الكمية *</label>
                <input type="number" name="quantity" value="{{ old('quantity', $inventory->quantity) }}" min="0" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">تاريخ الانتهاء</label>
                <input type="date" name="expiry_date" value="{{ old('expiry_date', $inventory->expiry_date?->format('Y-m-d')) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-emerald-700 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-emerald-800">تحديث</button>
                <a href="{{ route('inventories.index') }}" class="px-5 py-2 rounded-lg text-sm border border-slate-300 hover:bg-slate-50">إلغاء</a>
            </div>
        </form>
    </div>
@endsection
