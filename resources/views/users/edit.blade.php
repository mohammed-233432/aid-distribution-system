@extends('layouts.app')

@section('title', 'تعديل مستخدم')

@section('content')
    <div class="max-w-lg">
        <form action="{{ route('users.update', $user) }}" method="POST" class="bg-white rounded-xl border p-6 space-y-4 shadow-sm">
            @csrf @method('PUT')
            @include('users._form', ['user' => $user])
            <button type="submit" class="bg-emerald-700 text-white px-5 py-2 rounded-lg text-sm">تحديث</button>
        </form>
    </div>
@endsection
