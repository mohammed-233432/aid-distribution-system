<?php if($paginator->hasPages()): ?>
    <nav class="aid-pagination" role="navigation" aria-label="التنقل بين الصفحات">
        <p class="aid-pagination__summary">
            عرض <strong><?php echo e($paginator->firstItem()); ?></strong>–<strong><?php echo e($paginator->lastItem()); ?></strong>
            من أصل <strong><?php echo e($paginator->total()); ?></strong> نتيجة
        </p>

        <div class="aid-pagination__mobile">
            <?php if($paginator->onFirstPage()): ?>
                <span class="aid-pagination__button is-disabled">السابق</span>
            <?php else: ?>
                <a class="aid-pagination__button" href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev">السابق</a>
            <?php endif; ?>
            <span class="aid-pagination__current"><?php echo e($paginator->currentPage()); ?> / <?php echo e($paginator->lastPage()); ?></span>
            <?php if($paginator->hasMorePages()): ?>
                <a class="aid-pagination__button" href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next">التالي</a>
            <?php else: ?>
                <span class="aid-pagination__button is-disabled">التالي</span>
            <?php endif; ?>
        </div>

        <div class="aid-pagination__pages">
            <?php if($paginator->onFirstPage()): ?>
                <span class="aid-pagination__arrow is-disabled" aria-disabled="true">السابق</span>
            <?php else: ?>
                <a class="aid-pagination__arrow" href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev">السابق</a>
            <?php endif; ?>

            <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(is_string($element)): ?>
                    <span class="aid-pagination__ellipsis">…</span>
                <?php endif; ?>
                <?php if(is_array($element)): ?>
                    <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($page == $paginator->currentPage()): ?>
                            <span class="aid-pagination__page is-active" aria-current="page"><?php echo e($page); ?></span>
                        <?php else: ?>
                            <a class="aid-pagination__page" href="<?php echo e($url); ?>" aria-label="الانتقال إلى الصفحة <?php echo e($page); ?>"><?php echo e($page); ?></a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($paginator->hasMorePages()): ?>
                <a class="aid-pagination__arrow" href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next">التالي</a>
            <?php else: ?>
                <span class="aid-pagination__arrow is-disabled" aria-disabled="true">التالي</span>
            <?php endif; ?>
        </div>
    </nav>
<?php endif; ?>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/vendor/pagination/tailwind.blade.php ENDPATH**/ ?>