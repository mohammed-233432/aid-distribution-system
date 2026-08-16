<?php $__env->startSection('title', 'تسجيل عائلة'); ?>

<?php $__env->startSection('content'); ?>
    <div class="entity-form-page">
        <?php echo $__env->make('partials.form-hero', [
            'eyebrow' => 'ملف المستفيدين',
            'heading' => 'تسجيل عائلة جديدة',
            'description' => 'سجّل البيانات الأساسية والاحتياجات لتسهيل البحث وضمان وصول المساعدة بشكل أدق.',
            'code' => '03',
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="form-workspace">
        <form action="<?php echo e(route('families.store')); ?>" method="POST" class="form-card professional-form family-form">
            <?php echo csrf_field(); ?>
            <div>
                <label for="family_name" class="block text-sm font-medium text-slate-700 mb-1">اسم العائلة *</label>
                <input id="family_name" type="text" name="family_name" value="<?php echo e(old('family_name')); ?>" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="members_count" class="block text-sm font-medium text-slate-700 mb-1">عدد الأفراد *</label>
                <input id="members_count" type="number" name="members_count" value="<?php echo e(old('members_count', 1)); ?>" min="1" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="family_address" class="block text-sm font-medium text-slate-700 mb-1">العنوان</label>
                <input id="family_address" type="text" name="address" value="<?php echo e(old('address')); ?>" autocomplete="street-address"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="special_needs" class="block text-sm font-medium text-slate-700 mb-1">احتياجات خاصة</label>
                <input id="special_needs" type="text" name="special_needs" value="<?php echo e(old('special_needs')); ?>" placeholder="مثال: أطفال، مرضى..."
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="qr_code" class="block text-sm font-medium text-slate-700 mb-1">رمز QR (اختياري — يُولَّد تلقائياً)</label>
                <input id="qr_code" type="text" name="qr_code" value="<?php echo e(old('qr_code')); ?>"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary">حفظ العائلة</button>
                <a href="<?php echo e(route('families.index')); ?>" class="btn-secondary">إلغاء</a>
            </div>
        </form>
        <?php echo $__env->make('partials.form-guide', [
            'badge' => 'بيانات المستفيد',
            'title' => 'ملف واضح يسهل الرجوع إليه',
            'text' => 'تُستخدم هذه البيانات في البحث وسجل التوزيعات والتقارير، لذلك احرص على دقتها.',
            'items' => ['اكتب الاسم كما يظهر في الوثائق.', 'سجّل العدد الحالي للأفراد.', 'أضف الاحتياجات المهمة فقط.'],
        ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\families\create.blade.php ENDPATH**/ ?>