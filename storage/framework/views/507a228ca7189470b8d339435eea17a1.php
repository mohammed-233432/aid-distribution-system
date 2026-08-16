<?php ($iconClass = trim('ui-icon '.($class ?? ''))); ?>
<svg class="<?php echo e($iconClass); ?>" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <?php switch($name):
        case ('pdf'): ?>
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 15h2a2 2 0 0 0 0-4H8v6m6-6v6m0-6h3"/>
            <?php break; ?>
        <?php case ('excel'): ?>
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13l4 5m0-5-4 5m7-5h2m-2 3h2"/>
            <?php break; ?>
        <?php case ('csv'): ?>
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h2m-2 3h2m3-3h3m-3 3h3"/>
            <?php break; ?>
        <?php case ('filter'): ?>
            <path d="M4 5h16M7 12h10m-7 7h4"/>
            <?php break; ?>
        <?php case ('search'): ?>
            <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>
            <?php break; ?>
        <?php case ('plus'): ?>
            <path d="M12 5v14M5 12h14"/>
            <?php break; ?>
        <?php case ('gift'): ?>
            <path d="M20 12v8H4v-8M2 7h20v5H2zM12 7v13M12 7H7.5A2.5 2.5 0 1 1 10 4.5L12 7Zm0 0h4.5A2.5 2.5 0 1 0 14 4.5L12 7Z"/>
            <?php break; ?>
        <?php case ('stock'): ?>
            <path d="m21 8-9 5-9-5 9-5 9 5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/>
            <?php break; ?>
        <?php case ('family'): ?>
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
            <?php break; ?>
        <?php case ('distribution'): ?>
            <path d="M8 7h12m0 0-4-4m4 4-4 4M16 17H4m0 0 4 4m-4-4 4-4"/>
            <?php break; ?>
        <?php case ('warehouse'): ?>
            <path d="M3 21h18M5 21V7l7-4 7 4v14M9 10h6M9 14h6M9 18h6"/>
            <?php break; ?>
        <?php case ('chart'): ?>
            <path d="M4 19V9m6 10V5m6 14v-7m4 7H2"/>
            <?php break; ?>
        <?php case ('moon'): ?>
            <path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8Z"/>
            <?php break; ?>
        <?php case ('sun'): ?>
            <circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
            <?php break; ?>
        <?php case ('close'): ?>
            <path d="m6 6 12 12M18 6 6 18"/>
            <?php break; ?>
        <?php default: ?>
            <circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/>
    <?php endswitch; ?>
</svg>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\partials\icon.blade.php ENDPATH**/ ?>