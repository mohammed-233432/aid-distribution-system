<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b8069">
    <title>بطاقة QR — <?php echo e($family->family_name); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        html { color-scheme: light; }
        body {
            min-height: 100dvh;
            margin: 0;
            padding: clamp(1rem, 4vw, 2.5rem);
            display: grid;
            place-items: center;
            font-family: 'Cairo', 'Noto Sans Arabic', 'Segoe UI', sans-serif;
            background:
                radial-gradient(circle at 90% 5%, rgba(11,128,105,.12), transparent 24rem),
                linear-gradient(180deg, #f8fbfa, #edf4f1);
            color: #17372e;
        }
        button, a { -webkit-tap-highlight-color: transparent; }
        :focus-visible { outline: 3px solid rgba(11,128,105,.3); outline-offset: 3px; }
        .qr-card {
            position: relative;
            width: min(100%, 29rem);
            overflow: hidden;
            padding: clamp(1.25rem, 5vw, 2.4rem);
            border: 1px solid #d7e5df;
            border-radius: 1.35rem;
            background: rgba(255,255,255,.96);
            text-align: center;
            box-shadow: 0 24px 60px rgba(17, 62, 49, .13);
        }
        .qr-card::before { content: ''; position: absolute; inset: 0 0 auto; height: .32rem; background: linear-gradient(90deg, #076451, #16a085, #6ed7b9); }
        .qr-card__mark {
            display: grid;
            place-items: center;
            width: 3rem;
            height: 3rem;
            margin: 0 auto .85rem;
            border-radius: .95rem;
            background: linear-gradient(135deg, #0b8069, #076451);
            color: #fff;
            font-size: 1.05rem;
            font-weight: 900;
            box-shadow: 0 10px 24px rgba(11,128,105,.23);
        }
        .qr-card__eyebrow { margin: 0 0 .3rem; color: #668078; font-size: .72rem; font-weight: 800; letter-spacing: .02em; }
        .qr-card h1 { margin: 0 0 1.15rem; color: #123d32; font-size: clamp(1.2rem, 5vw, 1.55rem); line-height: 1.45; }
        .qr-image { display: grid; place-items: center; width: fit-content; margin: 0 auto 1rem; padding: .8rem; border: 1px solid #dce9e4; border-radius: 1rem; background: #fff; box-shadow: inset 0 0 0 5px #f4f9f7; }
        .qr-image svg { display: block; width: min(52vw, 12.5rem); height: auto; }
        .qr-code { width: fit-content; margin: 0 auto; padding: .4rem .75rem; border-radius: 99rem; background: #e4f5ef; color: #076451; font: 800 .95rem ui-monospace, SFMono-Regular, Menlo, monospace; letter-spacing: .07em; direction: ltr; }
        .qr-meta { margin: .85rem 0 0; color: #3e5e54; font-size: .86rem; font-weight: 700; }
        .qr-address { margin-top: .25rem; color: #6b8179; font-weight: 500; }
        .qr-needs { margin: .75rem 0 0; padding: .6rem .8rem; border: 1px solid #f2d8a8; border-radius: .75rem; background: #fff8e9; color: #91540c; font-size: .75rem; }
        .qr-actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .65rem; margin-top: 1.6rem; padding-top: 1.15rem; border-top: 1px solid #e4ece8; }
        .qr-actions a, .qr-actions button { display: inline-flex; align-items: center; justify-content: center; min-height: 2.9rem; padding: .55rem 1rem; border: 1px solid #c9ddd5; border-radius: .75rem; background: #fff; color: #275348; font: inherit; font-size: .8rem; font-weight: 850; text-decoration: none; cursor: pointer; transition: .18s ease; }
        .qr-actions a:hover { border-color: #80b8a7; background: #f4faf8; }
        .qr-actions button { border-color: #0b8069; background: linear-gradient(135deg, #0b8069, #076451); color: #fff; box-shadow: 0 8px 18px rgba(11,128,105,.18); }
        .qr-actions button:hover { translate: 0 -1px; box-shadow: 0 11px 22px rgba(11,128,105,.24); }
        @media (max-width: 390px) { .qr-actions { grid-template-columns: 1fr; } }
        @media print {
            @page { margin: 12mm; }
            body { min-height: auto; padding: 0; background: #fff; }
            .qr-card { width: 100%; max-width: 105mm; border-color: #b8cec5; box-shadow: none; break-inside: avoid; }
            .no-print { display: none !important; }
        }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { transition: none !important; } }
    </style>
</head>
<body>
    <div class="qr-card">
        <div class="qr-card__mark" aria-hidden="true">عون</div>
        <p class="qr-card__eyebrow">نظام توزيع المساعدات</p>
        <h1><?php echo e($family->family_name); ?></h1>
        <div class="qr-image">
            <?php echo \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->margin(1)->generate($family->qr_code); ?>

        </div>
        <p class="qr-code"><?php echo e($family->qr_code); ?></p>
        <p class="qr-meta"><?php echo e($family->members_count); ?> أفراد</p>
        <?php if($family->address): ?>
            <p class="qr-meta qr-address"><?php echo e($family->address); ?></p>
        <?php endif; ?>
        <?php if($family->special_needs): ?>
            <p class="qr-needs"><?php echo e($family->special_needs); ?></p>
        <?php endif; ?>
        <div class="qr-actions no-print">
            <button type="button" onclick="window.print()">طباعة</button>
            <a href="<?php echo e(route('families.show', $family)); ?>">رجوع</a>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\families\qr.blade.php ENDPATH**/ ?>