<?php $__env->startSection('title', 'العائلات المستفيدة'); ?>

<?php $__env->startSection('content'); ?>
    <div class="page-toolbar">
        <form method="GET" class="search-row">
            <div class="search-field">
                <label for="familySearch">بحث</label>
                <input id="familySearch" type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="بحث بالاسم أو العنوان...">
            </div>
            <button type="submit" class="btn-secondary">بحث</button>
        </form>
        <?php if(auth()->user()->hasPermission('families.create')): ?>
            <a href="<?php echo e(route('families.create')); ?>" class="btn-primary">+ تسجيل عائلة</a>
        <?php endif; ?>
    </div>

    <div class="table-card record-list-card families-list-card">
        <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <table class="table-cards record-table">
            <thead>
                <tr>
                    <th>اسم العائلة</th>
                    <th>الأفراد</th>
                    <th>الاحتياجات</th>
                    <th>توزيعات</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $families; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $family): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td data-label="اسم العائلة" class="record-primary"><strong><?php echo e($family->family_name); ?></strong></td>
                        <td data-label="الأفراد"><?php echo e($family->members_count); ?></td>
                        <td data-label="الاحتياجات"><?php echo e($family->special_needs ?? '—'); ?></td>
                        <td data-label="توزيعات"><?php echo e($family->distributions_count); ?></td>
                        <td data-label="إجراءات" class="actions-cell">
                            <a href="<?php echo e(route('families.show', $family)); ?>" class="link-action link-view">عرض</a>
                            <?php if(auth()->user()->hasPermission('families.update')): ?>
                                <a href="<?php echo e(route('families.edit', $family)); ?>" class="link-action link-edit">تعديل</a>
                            <?php endif; ?>
                            <?php if(auth()->user()->hasPermission('families.delete')): ?>
                                <form action="<?php echo e(route('families.destroy', $family)); ?>" method="POST" class="inline"
                                    data-confirm="حذف هذه العائلة؟">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="link-action link-delete">حذف</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr class="empty-row">
                        <td colspan="5">لا توجد عائلات مسجّلة.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php if($families->count() > 6): ?>
            <button type="button" class="families-expand-button" data-families-expand aria-expanded="false">
                عرض باقي العائلات في هذه الصفحة
            </button>
        <?php endif; ?>
        <?php if($families->hasPages()): ?>
            <div class="table-pager"><?php echo e($families->links()); ?></div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.querySelector('[data-families-expand]')?.addEventListener('click', function () {
        const card = document.querySelector('.families-list-card');
        const expanded = card.classList.toggle('is-expanded');
        this.setAttribute('aria-expanded', String(expanded));
        this.textContent = expanded ? 'عرض عناصر أقل' : 'عرض باقي العائلات في هذه الصفحة';
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/families/index.blade.php ENDPATH**/ ?>