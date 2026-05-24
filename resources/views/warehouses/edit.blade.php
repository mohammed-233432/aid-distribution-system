@extends('layouts.app')

@section('title', 'تعديل مخزن')

@section('content')
    <div class="max-w-lg">
        <form action="{{ route('warehouses.update', $warehouse) }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">اسم المخزن *</label>
                <input type="text" name="warehouse_name" value="{{ old('warehouse_name', $warehouse->warehouse_name) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">الموقع</label>
                <input type="text" name="location" value="{{ old('location', $warehouse->location) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-emerald-700 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-emerald-800">تحديث</button>
                <a href="{{ route('warehouses.index') }}" class="px-5 py-2 rounded-lg text-sm border border-slate-300 hover:bg-slate-50">إلغاء</a>
            </div>
        </form>
    </div>
@endsection
