<div>
    <label class="block text-sm font-medium mb-1">الاسم *</label>
    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required class="w-full rounded-lg border px-3 py-2 text-sm">
</div>
<div>
    <label class="block text-sm font-medium mb-1">البريد *</label>
    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="w-full rounded-lg border px-3 py-2 text-sm">
</div>
<div>
    <label class="block text-sm font-medium mb-1">كلمة المرور {{ isset($user) ? '(اتركها فارغة بدون تغيير)' : '*' }}</label>
    <input type="password" name="password" {{ isset($user) ? '' : 'required' }} class="w-full rounded-lg border px-3 py-2 text-sm">
</div>
<div>
    <label class="block text-sm font-medium mb-1">تأكيد كلمة المرور</label>
    <input type="password" name="password_confirmation" class="w-full rounded-lg border px-3 py-2 text-sm">
</div>
<div>
    <label class="block text-sm font-medium mb-1">الدور *</label>
    <select name="role" required class="w-full rounded-lg border px-3 py-2 text-sm">
        @foreach (['Manager' => 'مدير', 'Storekeeper' => 'أمين مخزن', 'Distributor' => 'موزّع'] as $val => $label)
            <option value="{{ $val }}" @selected(old('role', $user->role ?? 'Distributor') === $val)>{{ $label }}</option>
        @endforeach
    </select>
</div>
