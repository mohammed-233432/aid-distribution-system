@extends('layouts.app')

@section('title', 'تسجيل عائلة')

@section('content')
    <div class="max-w-lg">
        <form action="{{ route('families.store') }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">اسم العائلة *</label>
                <input type="text" name="family_name" value="{{ old('family_name') }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">عدد الأفراد *</label>
                <input type="number" name="members_count" value="{{ old('members_count', 1) }}" min="1" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">العنوان</label>
                <input type="text" name="address" value="{{ old('address') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">احتياجات خاصة</label>
                <input type="text" name="special_needs" value="{{ old('special_needs') }}" placeholder="مثال: أطفال، مرضى..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">رمز QR (اختياري — يُولَّد تلقائياً)</label>
                <input type="text" name="qr_code" value="{{ old('qr_code') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-emerald-700 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-emerald-800">حفظ</button>
                <a href="{{ route('families.index') }}" class="px-5 py-2 rounded-lg text-sm border border-slate-300 hover:bg-slate-50">إلغاء</a>
            </div>
        </form>
    </div>
@endsection
