<?php $__env->startSection('title', $family->family_name); ?>

<?php $__env->startSection('content'); ?>
    <div class="detail-grid">
        <div class="detail-card">
            <h3>بيانات العائلة</h3>
            <dl>
                <div>
                    <dt>عدد الأفراد</dt>
                    <dd><?php echo e($family->members_count); ?></dd>
                </div>
                <div>
                    <dt>العنوان</dt>
                    <dd><?php echo e($family->address ?? '—'); ?></dd>
                </div>
                <div>
                    <dt>احتياجات خاصة</dt>
                    <dd><?php echo e($family->special_needs ?? '—'); ?></dd>
                </div>
                <div>
                    <dt>رمز QR</dt>
                    <dd class="text-code"><?php echo e($family->qr_code); ?></dd>
                </div>
            </dl>
            <div class="form-actions">
                <?php if(auth()->user()->hasPermission('distributions.create')): ?><a href="<?php echo e(route('distributions.create', ['family_id' => $family->id])); ?>" class="btn-primary">توزيع مساعدة</a><?php endif; ?>
                <a href="<?php echo e(route('families.qr', $family)); ?>" target="_blank" rel="noopener" class="btn-secondary">طباعة QR</a>
                <?php if(auth()->user()->hasPermission('families.update')): ?>
                    <a href="<?php echo e(route('families.edit', $family)); ?>" class="btn-secondary">تعديل</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="table-card record-list-card family-history-card">
            <div class="panel-head">
                <h3>سجل التوزيعات</h3>
            </div>
            <?php if($family->distributions->isEmpty()): ?>
                <p class="empty-state">لم تستلم مساعدات بعد.</p>
            <?php else: ?>
                <?php echo $__env->make('partials.table-card-open', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <table class="table-cards record-table">
                    <thead>
                        <tr>
                            <th>الصنف</th>
                            <th>المخزن</th>
                            <th>الكمية</th>
                            <th>التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $family->distributions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td data-label="الصنف" class="record-primary"><strong><?php echo e($dist->item->item_name); ?></strong></td>
                                <td data-label="المخزن"><?php echo e($dist->item->warehouse->warehouse_name); ?></td>
                                <td data-label="الكمية"><?php echo e($dist->quantity_distributed); ?></td>
                                <td data-label="التاريخ"><?php echo e($dist->distribution_date->format('Y-m-d')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
                <?php echo $__env->make('partials.table-card-close', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\families\show.blade.php ENDPATH**/ ?>