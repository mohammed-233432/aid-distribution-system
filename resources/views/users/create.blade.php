@extends('layouts.app')

@section('title', 'مستخدم جديد')

@section('content')
    <div class="max-w-lg">
        <form action="{{ route('users.store') }}" method="POST" class="bg-white rounded-xl border p-6 space-y-4 shadow-sm">
            @csrf
            @include('users._form')
            <button type="submit" class="bg-emerald-700 text-white px-5 py-2 rounded-lg text-sm">حفظ</button>
        </form>
    </div>
@endsection
