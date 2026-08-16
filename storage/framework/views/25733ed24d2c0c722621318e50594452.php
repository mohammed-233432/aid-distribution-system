<?php $__env->startSection('title', 'إدخال الجرد'); ?>

<?php $__env->startSection('content'); ?>
    <header class="stock-count-hero section-gap">
        <div><span class="stock-count-hero__eyebrow"><?php echo e($stockCount->warehouse->warehouse_name); ?></span><h1>إدخال الكميات الفعلية</h1><p dir="ltr"><?php echo e($stockCount->count_number); ?></p></div>
        <span class="status-badge stock-count-status--draft">مسودة</span>
    </header>

    <form action="<?php echo e(route('stock-counts.update', $stockCount)); ?>" method="POST" class="stock-count-entry-form" id="stockCountEntryForm">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div class="count-entry-toolbar">
            <div class="search-field"><label for="countItemSearch">بحث داخل الأصناف</label><input id="countItemSearch" type="search" placeholder="اكتب اسم الصنف" autocomplete="off"></div>
            <div class="count-entry-summary" aria-live="polite">
                <span>الأصناف <strong id="countItemsTotal"><?php echo e($stockCount->items->count()); ?></strong></span>
                <span>تم عدّها <strong id="countItemsCompleted"><?php echo e($stockCount->items->whereNotNull('actual_quantity')->count()); ?></strong></span>
                <span>بها فرق <strong id="countItemsDifferent"><?php echo e($stockCount->items->filter(fn($item) => $item->difference !== null && $item->difference !== 0)->count()); ?></strong></span>
            </div>
        </div>

        <section class="table-card count-sheet-card">
            <div class="panel-head"><h3>ورقة الجرد</h3><span>أدخل صفراً إذا لم توجد كمية فعلية</span></div>
            <div class="count-sheet-list">
                <?php $__currentLoopData = $stockCount->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $actual = old("items.{$item->id}.actual_quantity", $item->actual_quantity);
                        $difference = $actual === null || $actual === '' ? null : (int) $actual - $item->system_quantity;
                    ?>
                    <article class="count-sheet-row" data-count-row data-item-name="<?php echo e(mb_strtolower($item->item_name)); ?>">
                        <div class="count-sheet-item"><span>الصنف</span><strong><?php echo e($item->item_name); ?></strong></div>
                        <div class="count-sheet-system"><span>رصيد النظام</span><strong><?php echo e(number_format($item->system_quantity)); ?></strong></div>
                        <label class="count-sheet-actual" for="actual_<?php echo e($item->id); ?>"><span>الكمية الفعلية *</span><input id="actual_<?php echo e($item->id); ?>" type="number" min="0" max="1000000000" step="1" inputmode="numeric" name="items[<?php echo e($item->id); ?>][actual_quantity]" value="<?php echo e($actual); ?>" data-count-actual data-system="<?php echo e($item->system_quantity); ?>"></label>
                        <div class="count-sheet-difference"><span>الفرق</span><strong data-count-difference class="<?php echo e($difference < 0 ? 'is-negative' : ($difference > 0 ? 'is-positive' : '')); ?>"><?php echo e($difference === null ? '—' : ($difference > 0 ? '+' : '').$difference); ?></strong></div>
                        <label class="count-sheet-reason" for="reason_<?php echo e($item->id); ?>"><span>سبب الفرق</span><input id="reason_<?php echo e($item->id); ?>" type="text" maxlength="500" name="items[<?php echo e($item->id); ?>][reason]" value="<?php echo e(old("items.{$item->id}.reason", $item->reason)); ?>" placeholder="مطلوب عند وجود فرق" data-count-reason></label>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <p class="empty-state count-search-empty" id="countSearchEmpty" hidden>لا يوجد صنف مطابق للبحث.</p>
        </section>

        <section class="form-card count-session-notes">
            <label for="notes">ملاحظات عامة</label>
            <textarea id="notes" name="notes" rows="3"><?php echo e(old('notes', $stockCount->notes)); ?></textarea>
        </section>

        <div class="count-entry-actions">
            <button type="submit" name="action" value="save" class="btn-secondary">حفظ المسودة</button>
            <button type="submit" name="action" value="submit" class="btn-primary">حفظ وإرسال للاعتماد</button>
            <a href="<?php echo e(route('stock-counts.show', $stockCount)); ?>" class="btn-secondary">رجوع</a>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    (function () {
        var rows = Array.from(document.querySelectorAll('[data-count-row]'));
        var search = document.getElementById('countItemSearch');
        var completed = document.getElementById('countItemsCompleted');
        var different = document.getElementById('countItemsDifferent');
        var empty = document.getElementById('countSearchEmpty');

        function refreshRow(row) {
            var input = row.querySelector('[data-count-actual]');
            var output = row.querySelector('[data-count-difference]');
            var reason = row.querySelector('[data-count-reason]');
            var hasValue = input.value !== '';
            var delta = hasValue ? Number(input.value) - Number(input.dataset.system) : null;
            output.textContent = delta === null ? '—' : (delta > 0 ? '+' : '') + delta;
            output.classList.toggle('is-positive', delta > 0);
            output.classList.toggle('is-negative', delta < 0);
            row.classList.toggle('has-difference', delta !== null && delta !== 0);
            reason.required = delta !== null && delta !== 0;
        }

        function refreshSummary() {
            var completeCount = 0;
            var differenceCount = 0;
            rows.forEach(function (row) {
                refreshRow(row);
                var input = row.querySelector('[data-count-actual]');
                if (input.value !== '') {
                    completeCount++;
                    if (Number(input.value) !== Number(input.dataset.system)) differenceCount++;
                }
            });
            completed.textContent = completeCount;
            different.textContent = differenceCount;
        }

        rows.forEach(function (row) {
            row.querySelector('[data-count-actual]').addEventListener('input', refreshSummary);
        });
        search && search.addEventListener('input', function () {
            var query = search.value.trim().toLocaleLowerCase('ar');
            var visible = 0;
            rows.forEach(function (row) {
                var matches = !query || row.dataset.itemName.includes(query);
                row.hidden = !matches;
                if (matches) visible++;
            });
            empty.hidden = visible !== 0;
        });
        refreshSummary();
    })();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\stock-counts\edit.blade.php ENDPATH**/ ?>