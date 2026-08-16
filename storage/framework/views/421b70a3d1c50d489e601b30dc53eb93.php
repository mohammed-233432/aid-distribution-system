<?php $__env->startPush('scripts'); ?>
<script>
    (function () {
        var typeField = document.getElementById('donation_type');
        var warehouseField = document.getElementById('warehouse_id');
        var warehouseWrap = document.getElementById('donationWarehouseField');
        var itemsSection = document.getElementById('donationItemsSection');
        var rows = document.getElementById('donationItemRows');
        var template = document.getElementById('donationItemTemplate');
        var addButton = document.getElementById('addDonationItem');
        var nextIndex = rows ? rows.querySelectorAll('[data-donation-item]').length : 0;

        if (!typeField || !warehouseField || !itemsSection || !rows || !template) return;

        function filterInventoryOptions(select) {
            var warehouseId = warehouseField.value;
            Array.from(select.options).forEach(function (option) {
                if (!option.value) return;
                var allowed = !warehouseId || option.dataset.warehouse === warehouseId;
                option.hidden = !allowed;
                option.disabled = !allowed;
                if (!allowed && option.selected) select.value = '';
            });
        }

        function refreshRows() {
            var inKind = typeField.value === 'in_kind';
            warehouseWrap.hidden = !inKind;
            itemsSection.hidden = !inKind;
            warehouseField.disabled = !inKind;
            warehouseField.required = inKind;
            rows.querySelectorAll('input, select').forEach(function (field) {
                field.disabled = !inKind;
            });
            rows.querySelectorAll('[data-inventory-select]').forEach(function (select) {
                select.required = inKind;
                filterInventoryOptions(select);
            });
            rows.querySelectorAll('input[name$="[quantity]"]').forEach(function (input) {
                input.required = inKind;
            });
        }

        function addRow() {
            var html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++));
            rows.insertAdjacentHTML('beforeend', html);
            refreshRows();
        }

        addButton.addEventListener('click', addRow);
        typeField.addEventListener('change', refreshRows);
        warehouseField.addEventListener('change', refreshRows);
        rows.addEventListener('click', function (event) {
            var button = event.target.closest('[data-remove-item]');
            if (!button) return;
            var row = button.closest('[data-donation-item]');
            if (rows.querySelectorAll('[data-donation-item]').length > 1) {
                row.remove();
            } else {
                row.querySelectorAll('input').forEach(function (input) { input.value = input.name.endsWith('[quantity]') ? '1' : ''; });
                row.querySelectorAll('select').forEach(function (select) { select.value = ''; });
            }
            refreshRows();
        });

        refreshRows();
    })();
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\donations\_scripts.blade.php ENDPATH**/ ?>