<?php $__env->startPush('scripts'); ?>
<script>
    (function () {
        var source = document.getElementById('source_warehouse_id');
        var destination = document.getElementById('destination_warehouse_id');
        var rows = document.getElementById('transferItemRows');
        var template = document.getElementById('transferItemTemplate');
        var add = document.getElementById('addTransferItem');
        var nextIndex = rows ? rows.querySelectorAll('[data-transfer-item]').length : 0;
        if (!source || !destination || !rows || !template || !add) return;

        function refreshRow(row) {
            var select = row.querySelector('[data-transfer-inventory]');
            var quantity = row.querySelector('[data-transfer-quantity]');
            var available = row.querySelector('[data-transfer-available]');
            Array.from(select.options).forEach(function (option) {
                if (!option.value) return;
                var allowed = source.value && option.dataset.warehouse === source.value;
                option.hidden = !allowed;
                option.disabled = !allowed;
                if (!allowed && option.selected) select.value = '';
            });
            var selected = select.selectedOptions[0];
            var amount = selected && selected.value ? Number(selected.dataset.available) : null;
            available.textContent = amount === null ? 'اختر الصنف لمعرفة المتاح' : 'المتاح حالياً: ' + amount;
            quantity.max = amount === null ? '1000000000' : String(amount);
            row.classList.toggle('is-over-limit', amount !== null && Number(quantity.value) > amount);
        }

        function refresh() {
            Array.from(destination.options).forEach(function (option) {
                if (!option.value) return;
                option.disabled = option.value === source.value;
                option.hidden = option.value === source.value;
                if (option.selected && option.disabled) destination.value = '';
            });
            rows.querySelectorAll('[data-transfer-item]').forEach(refreshRow);
        }

        add.addEventListener('click', function () {
            rows.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', String(nextIndex++)));
            refresh();
        });
        source.addEventListener('change', refresh);
        destination.addEventListener('change', refresh);
        rows.addEventListener('change', function (event) { var row = event.target.closest('[data-transfer-item]'); if (row) refreshRow(row); });
        rows.addEventListener('input', function (event) { var row = event.target.closest('[data-transfer-item]'); if (row) refreshRow(row); });
        rows.addEventListener('click', function (event) {
            var button = event.target.closest('[data-remove-transfer-item]');
            if (!button) return;
            var row = button.closest('[data-transfer-item]');
            if (rows.querySelectorAll('[data-transfer-item]').length > 1) row.remove();
            else { row.querySelector('select').value = ''; row.querySelector('input').value = '1'; refreshRow(row); }
        });
        refresh();
    })();
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views/stock-transfers/_scripts.blade.php ENDPATH**/ ?>