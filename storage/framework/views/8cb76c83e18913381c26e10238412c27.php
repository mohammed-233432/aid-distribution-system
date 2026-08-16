<?php
    $editing = isset($organization) && $organization;
    $contact = $primaryContact ?? null;
?>

<div>
    <label for="name_ar">اسم الجهة بالعربية *</label>
    <input id="name_ar" type="text" name="name_ar" value="<?php echo e(old('name_ar', $editing ? $organization->name_ar : '')); ?>" required autocomplete="organization">
</div>
<div>
    <label for="name_en">اسم الجهة بالإنجليزية</label>
    <input id="name_en" type="text" name="name_en" value="<?php echo e(old('name_en', $editing ? $organization->name_en : '')); ?>" dir="ltr" autocomplete="organization">
</div>
<div>
    <label for="type">نوع الجهة *</label>
    <select id="type" name="type" required>
        <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($value); ?>" <?php if(old('type', $editing ? $organization->type : 'donor') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>
<div>
    <label for="registration_number">رقم التسجيل أو المرجع</label>
    <input id="registration_number" type="text" name="registration_number" value="<?php echo e(old('registration_number', $editing ? $organization->registration_number : '')); ?>" dir="ltr">
</div>
<div>
    <label for="country">الدولة</label>
    <input id="country" type="text" name="country" value="<?php echo e(old('country', $editing ? $organization->country : '')); ?>" autocomplete="country-name">
</div>
<div>
    <label for="is_active">حالة الجهة *</label>
    <select id="is_active" name="is_active" required>
        <option value="1" <?php if((string) old('is_active', $editing ? (int) $organization->is_active : 1) === '1'): echo 'selected'; endif; ?>>نشطة</option>
        <option value="0" <?php if((string) old('is_active', $editing ? (int) $organization->is_active : 1) === '0'): echo 'selected'; endif; ?>>غير نشطة</option>
    </select>
</div>
<div>
    <label for="phone">هاتف الجهة</label>
    <input id="phone" type="tel" name="phone" value="<?php echo e(old('phone', $editing ? $organization->phone : '')); ?>" dir="ltr" autocomplete="tel">
</div>
<div>
    <label for="email">البريد الإلكتروني</label>
    <input id="email" type="email" name="email" value="<?php echo e(old('email', $editing ? $organization->email : '')); ?>" dir="ltr" autocomplete="email">
</div>
<div class="form-span-2">
    <label for="website">الموقع الإلكتروني</label>
    <input id="website" type="url" name="website" value="<?php echo e(old('website', $editing ? $organization->website : '')); ?>" placeholder="https://example.org" dir="ltr" autocomplete="url">
</div>
<div class="form-span-2">
    <label for="address">العنوان</label>
    <input id="address" type="text" name="address" value="<?php echo e(old('address', $editing ? $organization->address : '')); ?>" autocomplete="street-address">
</div>
<div class="form-span-2">
    <label for="notes">ملاحظات عن الجهة</label>
    <textarea id="notes" name="notes" rows="3"><?php echo e(old('notes', $editing ? $organization->notes : '')); ?></textarea>
</div>

<h2 class="form-section-heading"><span>جهة الاتصال الرئيسية</span><small>اختياري — يمكن تحديثها لاحقاً</small></h2>

<div>
    <label for="contact_name">اسم المسؤول</label>
    <input id="contact_name" type="text" name="contact_name" value="<?php echo e(old('contact_name', $contact?->name)); ?>" autocomplete="name">
</div>
<div>
    <label for="contact_job_title">المسمى الوظيفي</label>
    <input id="contact_job_title" type="text" name="contact_job_title" value="<?php echo e(old('contact_job_title', $contact?->job_title)); ?>" autocomplete="organization-title">
</div>
<div>
    <label for="contact_phone">هاتف المسؤول</label>
    <input id="contact_phone" type="tel" name="contact_phone" value="<?php echo e(old('contact_phone', $contact?->phone)); ?>" dir="ltr" autocomplete="tel">
</div>
<div>
    <label for="contact_email">بريد المسؤول</label>
    <input id="contact_email" type="email" name="contact_email" value="<?php echo e(old('contact_email', $contact?->email)); ?>" dir="ltr" autocomplete="email">
</div>
<div class="form-span-2">
    <label for="contact_notes">ملاحظات التواصل</label>
    <textarea id="contact_notes" name="contact_notes" rows="2"><?php echo e(old('contact_notes', $contact?->notes)); ?></textarea>
</div>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\organizations\_form.blade.php ENDPATH**/ ?>