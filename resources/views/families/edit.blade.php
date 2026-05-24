@extends('layouts.app')

@section('title', 'تعديل عائلة')

@section('content')
    <div class="max-w-lg">
        <form action="{{ route('families.update', $family) }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">اسم العائلة *</label>
                <input type="text" name="family_name" value="{{ old('family_name', $family->family_name) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">عدد الأفراد *</label>
                <input type="number" name="members_count" value="{{ old('members_count', $family->members_count) }}" min="1" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">العنوان</label>
                <input type="text" name="address" value="{{ old('address', $family->address) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">احتياجات خاصة</label>
                <input type="text" name="special_needs" value="{{ old('special_needs', $family->special_needs) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">رمز QR</label>
                <input type="text" name="qr_code" value="{{ old('qr_code', $family->qr_code) }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-emerald-700 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-emerald-800">تحديث</button>
                <a href="{{ route('families.index') }}" class="px-5 py-2 rounded-lg text-sm border border-slate-300 hover:bg-slate-50">إلغاء</a>
            </div>
        </form>
    </div>
@endsection
