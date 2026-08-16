<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: dejavusans, sans-serif;
            font-size: 11pt;
            direction: rtl;
            text-align: right;
            color: #1e293b;
        }
        h1 { font-size: 16pt; color: #047857; margin-bottom: 4px; }
        h2 { font-size: 12pt; margin-top: 18px; margin-bottom: 8px; color: #334155; }
        .meta { font-size: 10pt; color: #64748b; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: right; }
        th { background: #ecfdf5; color: #065f46; font-weight: bold; }
        tr:nth-child(even) td { background: #f8fafc; }
        .empty { text-align: center; color: #94a3b8; padding: 12px; }
    </style>
</head>
<body>
    <h1>تقرير المخزون</h1>
    <p class="meta">تاريخ التقرير: <?php echo e(date('Y-m-d')); ?> — نظام توزيع المساعدات</p>

    <h2>مخزون منخفض (<?php echo e(number_format($lowStockThreshold)); ?> وحدة أو أقل)</h2>
    <table>
        <thead>
            <tr>
                <th>الصنف</th>
                <th>المخزن</th>
                <th>الكمية</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($i->item_name); ?></td>
                    <td><?php echo e($i->warehouse->warehouse_name); ?></td>
                    <td><?php echo e($i->quantity); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="3" class="empty">لا توجد أصناف منخفضة</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h2>أصناف تنتهي خلال <?php echo e(number_format($expiryWarningDays)); ?> يوماً</h2>
    <table>
        <thead>
            <tr>
                <th>الصنف</th>
                <th>المخزن</th>
                <th>الكمية</th>
                <th>تاريخ الانتهاء</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $expiring; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($i->item_name); ?></td>
                    <td><?php echo e($i->warehouse->warehouse_name); ?></td>
                    <td><?php echo e($i->quantity); ?></td>
                    <td><?php echo e($i->expiry_date?->format('Y-m-d')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="4" class="empty">لا توجد أصناف قريبة الانتهاء</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/reports/pdf-stock.blade.php ENDPATH**/ ?>