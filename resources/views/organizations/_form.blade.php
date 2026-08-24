@php
    $editing = isset($organization) && $organization;
    $contact = $primaryContact ?? null;
@endphp

<div>
    <label for="name_ar">اسم الجهة بالعربية *</label>
    <input id="name_ar" type="text" name="name_ar" value="{{ old('name_ar', $editing ? $organization->name_ar : '') }}" required autocomplete="organization">
</div>
<div>
    <label for="name_en">اسم الجهة بالإنجليزية</label>
    <input id="name_en" type="text" name="name_en" value="{{ old('name_en', $editing ? $organization->name_en : '') }}" dir="ltr" autocomplete="organization">
</div>
<div>
    <label for="type">نوع الجهة *</label>
    <select id="type" name="type" required>
        @foreach ($types as $value => $label)
            <option value="{{ $value }}" @selected(old('type', $editing ? $organization->type : 'donor') === $value)>{{ $label }}</option>
        @endforeach
    </select>
</div>
<div>
    <label for="support_type">أسلوب الدعم *</label>
    <select id="support_type" name="support_type" required>
        @foreach ($supportTypes as $value => $label)
            <option value="{{ $value }}" @selected(old('support_type', $editing ? $organization->support_type : 'financial') === $value)>{{ $label }}</option>
        @endforeach
    </select>
</div>
<div>
    <label for="registration_number">رقم التسجيل أو المرجع</label>
    <input id="registration_number" type="text" name="registration_number" value="{{ old('registration_number', $editing ? $organization->registration_number : '') }}" dir="ltr">
</div>
<div>
    <label for="country">الدولة</label>
    <input id="country" type="text" name="country" value="{{ old('country', $editing ? $organization->country : '') }}" autocomplete="country-name">
</div>
<div>
    <label for="is_active">حالة الجهة *</label>
    <select id="is_active" name="is_active" required>
        <option value="1" @selected((string) old('is_active', $editing ? (int) $organization->is_active : 1) === '1')>نشطة</option>
        <option value="0" @selected((string) old('is_active', $editing ? (int) $organization->is_active : 1) === '0')>غير نشطة</option>
    </select>
</div>
<div>
    <label for="phone">هاتف الجهة</label>
    <input id="phone" type="tel" name="phone" value="{{ old('phone', $editing ? $organization->phone : '') }}" dir="ltr" autocomplete="tel">
</div>
<div>
    <label for="email">البريد الإلكتروني</label>
    <input id="email" type="email" name="email" value="{{ old('email', $editing ? $organization->email : '') }}" dir="ltr" autocomplete="email">
</div>
<div class="form-span-2">
    <label for="website">الموقع الإلكتروني</label>
    <input id="website" type="url" name="website" value="{{ old('website', $editing ? $organization->website : '') }}" placeholder="https://example.org" dir="ltr" autocomplete="url">
</div>
<div class="form-span-2">
    <label for="address">العنوان</label>
    <input id="address" type="text" name="address" value="{{ old('address', $editing ? $organization->address : '') }}" autocomplete="street-address">
</div>
<div class="form-span-2">
    <label for="notes">ملاحظات عن الجهة</label>
    <textarea id="notes" name="notes" rows="3">{{ old('notes', $editing ? $organization->notes : '') }}</textarea>
</div>

<h2 class="form-section-heading"><span>جهة الاتصال الرئيسية</span><small>اختياري — يمكن تحديثها لاحقاً</small></h2>

<div>
    <label for="contact_name">اسم المسؤول</label>
    <input id="contact_name" type="text" name="contact_name" value="{{ old('contact_name', $contact?->name) }}" autocomplete="name">
</div>
<div>
    <label for="contact_job_title">المسمى الوظيفي</label>
    <input id="contact_job_title" type="text" name="contact_job_title" value="{{ old('contact_job_title', $contact?->job_title) }}" autocomplete="organization-title">
</div>
<div>
    <label for="contact_phone">هاتف المسؤول</label>
    <input id="contact_phone" type="tel" name="contact_phone" value="{{ old('contact_phone', $contact?->phone) }}" dir="ltr" autocomplete="tel">
</div>
<div>
    <label for="contact_email">بريد المسؤول</label>
    <input id="contact_email" type="email" name="contact_email" value="{{ old('contact_email', $contact?->email) }}" dir="ltr" autocomplete="email">
</div>
<div class="form-span-2">
    <label for="contact_notes">ملاحظات التواصل</label>
    <textarea id="contact_notes" name="contact_notes" rows="2">{{ old('contact_notes', $contact?->notes) }}</textarea>
</div>
