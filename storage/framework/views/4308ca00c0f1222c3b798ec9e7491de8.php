<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: dejavusans, sans-serif;
            font-size: 10.5pt;
            direction: rtl;
            text-align: right;
            color: #1e293b;
            line-height: 1.6;
        }
        h1 {
            font-size: 18pt;
            color: #047857;
            text-align: center;
            margin-bottom: 6px;
        }
        .subtitle {
            text-align: center;
            font-size: 10pt;
            color: #64748b;
            margin-bottom: 20px;
        }
        h2 {
            font-size: 13pt;
            color: #065f46;
            margin-top: 18px;
            margin-bottom: 8px;
            border-bottom: 1px solid #a7f3d0;
            padding-bottom: 4px;
        }
        h3 {
            font-size: 11pt;
            color: #334155;
            margin-top: 12px;
            margin-bottom: 6px;
        }
        p { margin: 0 0 8px; }
        ul { margin: 4px 0 10px; padding-right: 18px; }
        li { margin-bottom: 4px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0 12px;
            font-size: 9.5pt;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 5px 7px;
            text-align: right;
        }
        th { background: #ecfdf5; color: #065f46; }
        .page-break { page-break-before: always; }
        .summary-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 10px 12px;
            margin-top: 16px;
        }
    </style>
</head>
<body>

    <h1>تحليل مشروع AidDistribution</h1>
    <p class="subtitle">نظام إدارة توزيع المساعدات — وثيقة تحليل شاملة<br>تاريخ الإعداد: <?php echo e(date('Y-m-d')); ?></p>

    
    <h2>1. نظرة عامة على المشروع</h2>
    <p><strong>AidDistribution</strong> (نظام توزيع المساعدات) هو تطبيق ويب لإدارة سلسلة توزيع المساعدات الإنسانية: من المخازن والمخزون إلى العائلات المستفيدة وسجل التوزيعات.</p>

    <h3>1.1 الهدف</h3>
    <p>تتبّع المخزون، تسجيل العائلات، تنفيذ التوزيعات، وإنتاج تقارير — مع ضوابط تمنع التكرار والإسراف (مثل الحد الشهري لكل عائلة).</p>

    <h3>1.2 المستخدمون والأدوار</h3>
    <table>
        <thead>
            <tr><th>الدور</th><th>الصلاحيات الرئيسية</th></tr>
        </thead>
        <tbody>
            <tr><td>Manager (مدير)</td><td>إدارة المستخدمين، المخازن، المخزون، العائلات، إلغاء التوزيعات، التقارير</td></tr>
            <tr><td>Storekeeper (أمين مخزن)</td><td>المخازن، المخزون، العائلات، إلغاء التوزيعات</td></tr>
            <tr><td>Distributor (موزّع)</td><td>عرض العائلات، إنشاء توزيعات، عرض السجل والتقارير</td></tr>
        </tbody>
    </table>

    <h3>1.3 الوحدات الوظيفية</h3>
    <ul>
        <li>المصادقة — تسجيل الدخول والخروج</li>
        <li>لوحة التحكم — إحصائيات وتنبيهات</li>
        <li>المخازن — CRUD كامل</li>
        <li>المخزون — إدارة الأصناف والكميات وتواريخ الانتهاء</li>
        <li>العائلات — تسجيل + QR + سجل التوزيعات</li>
        <li>التوزيعات — تسجيل وإلغاء مع تحديث المخزون</li>
        <li>التقارير — PDF للمخزون المنخفض والتوزيعات</li>
        <li>المستخدمون — إدارة الحسابات (للمدير فقط)</li>
    </ul>

    <h3>1.4 الكيانات الأساسية</h3>
    <ul>
        <li><strong>Warehouse:</strong> مخازن متعددة بمواقع مختلفة</li>
        <li><strong>Inventory:</strong> أصناف بكميات وتواريخ انتهاء</li>
        <li><strong>Family:</strong> عائلات مستفيدة مع احتياجات خاصة ورمز QR فريد</li>
        <li><strong>Distribution:</strong> سجل كل عملية توزيع (عائلة + صنف + كمية + تاريخ + المستخدم)</li>
        <li><strong>User:</strong> مستخدمو النظام بأدوار محددة</li>
    </ul>

    <div class="page-break"></div>

    
    <h2>2. الأدوات والتقنيات المستخدمة</h2>

    <h3>2.1 Backend</h3>
    <table>
        <thead><tr><th>الأداة</th><th>الإصدار</th><th>الاستخدام</th></tr></thead>
        <tbody>
            <tr><td>PHP</td><td>^8.3</td><td>لغة الخادم</td></tr>
            <tr><td>Laravel</td><td>^13.8</td><td>إطار العمل (MVC، Auth، Eloquent، Migrations)</td></tr>
            <tr><td>MySQL / SQLite</td><td>—</td><td>قاعدة البيانات (SQLite للاختبار)</td></tr>
            <tr><td>Composer</td><td>—</td><td>إدارة حزم PHP</td></tr>
        </tbody>
    </table>

    <h3>2.2 مكتبات PHP</h3>
    <ul>
        <li>laravel/framework — نواة التطبيق</li>
        <li>mpdf/mpdf — تصدير PDF بالعربية (RTL)</li>
        <li>barryvdh/laravel-dompdf — مثبتة</li>
        <li>simplesoftwareio/simple-qrcode — رموز QR للعائلات</li>
        <li>laravel/tinker — REPL للتطوير</li>
    </ul>

    <h3>2.3 Frontend</h3>
    <ul>
        <li>Blade — قوالب العرض</li>
        <li>Tailwind CSS v4 — تنسيق عبر Vite</li>
        <li>Vite 8 — بناء الأصول</li>
        <li>Cairo (Google Fonts) — خط عربي</li>
        <li>CDN Tailwind — fallback عند عدم وجود build</li>
    </ul>

    <h3>2.4 أدوات التطوير</h3>
    <ul>
        <li>PHPUnit 12 — اختبارات</li>
        <li>Laravel Pint — تنسيق الكود</li>
        <li>Laravel Pail — عرض السجلات</li>
        <li>Faker — بيانات وهمية</li>
        <li>Concurrently — تشغيل serve + queue + vite معاً</li>
    </ul>

    <h3>2.5 البنية التحتية</h3>
    <ul>
        <li>Laragon — تطوير محلي (http://aiddistribution.test)</li>
        <li>Document Root → مجلد public/</li>
        <li>توثيق النشر في DEPLOYMENT.md و HOSTING.md</li>
    </ul>

    <div class="page-break"></div>

    
    <h2>3. منهجية العمل</h2>
    <p>المشروع يتبع <strong>منهجية تطوير تكرارية (Iterative)</strong> ضمن نموذج <strong>MVC</strong> لـ Laravel:</p>
    <p>تحليل المتطلبات → تصميم قاعدة البيانات → Migrations + Models → Controllers + Services → Blade Views → Seeders + Config → اختبار يدوي + نشر</p>

    <h3>3.1 المبادئ المطبّقة</h3>
    <ul>
        <li><strong>فصل المسؤوليات:</strong> Controllers للـ HTTP، Models للعلاقات، Services لقواعد الأعمال</li>
        <li><strong>RBAC:</strong> Middleware EnsureRole على المسارات + دوال مساعدة في User</li>
        <li><strong>Configuration over Code:</strong> config/aid.php + متغيرات .env</li>
        <li><strong>Transactions &amp; Locking:</strong> DB::transaction + lockForUpdate() عند التوزيع</li>
        <li><strong>Caching:</strong> إحصائيات Dashboard مخزّنة 5 دقائق</li>
        <li><strong>Migration-driven schema:</strong> تطور قاعدة البيانات عبر migrations مع indexes</li>
    </ul>

    <div class="page-break"></div>

    
    <h2>4. التحليل</h2>

    <h3>4.1 تحليل المتطلبات الوظيفية</h3>
    <table>
        <thead><tr><th>المتطلب</th><th>الحالة</th><th>التفاصيل</th></tr></thead>
        <tbody>
            <tr><td>إدارة مخازن متعددة</td><td>✅</td><td>CRUD كامل</td></tr>
            <tr><td>إدارة مخزون</td><td>✅</td><td>بحث، تصفية حسب المخزن، تاريخ انتهاء</td></tr>
            <tr><td>تسجيل عائلات</td><td>✅</td><td>QR تلقائي FAM-XXXXXXXX</td></tr>
            <tr><td>توزيع مساعدات</td><td>✅</td><td>خصم من المخزون + سجل</td></tr>
            <tr><td>حد شهري للعائلة</td><td>✅</td><td>قابل للتكوين — افتراضي: 2</td></tr>
            <tr><td>إلغاء توزيع</td><td>✅</td><td>إرجاع الكمية للمخزون</td></tr>
            <tr><td>تقارير PDF</td><td>✅</td><td>مخزون منخفض + توزيعات</td></tr>
            <tr><td>أدوار مستخدمين</td><td>✅</td><td>3 أدوار</td></tr>
            <tr><td>لوحة تحكم</td><td>✅</td><td>إحصائيات + تنبيهات</td></tr>
            <tr><td>بحث AJAX</td><td>✅</td><td>عائلات وأصناف عند التوزيع</td></tr>
        </tbody>
    </table>

    <h3>4.2 تحليل قاعدة البيانات</h3>
    <p><strong>الجداول:</strong> users, warehouses, inventories, families, distributions</p>
    <p><strong>العلاقات:</strong></p>
    <ul>
        <li>Family → hasMany → Distribution</li>
        <li>Warehouse → hasMany → Inventory</li>
        <li>Inventory → belongsTo → Warehouse, hasMany → Distribution</li>
        <li>Distribution → belongsTo → Family, Inventory, User</li>
        <li>Foreign Keys مع onDelete(cascade)</li>
        <li>Indexes على family_name, qr_code, distribution_date, (family_id, distribution_date)</li>
    </ul>

    <h3>4.3 تحليل قواعد الأعمال</h3>
    <ul>
        <li>الحد الشهري: AidRules::monthlyLimitMessage() — افتراضي 2 توزيع/شهر/عائلة</li>
        <li>المخزون المنخفض: عتبة ثابتة &lt; 50 في Dashboard والتقارير</li>
        <li>التوزيع: Transaction + قفل صف المخزون قبل الخصم</li>
        <li>PDF: حد أقصى 500 سجل مع إشارة truncated</li>
        <li>تنبيه انتهاء الصلاحية: قبل 30 يوماً (قابل للتكوين)</li>
    </ul>

    <h3>4.4 تحليل الأمان</h3>
    <ul>
        <li>✅ Laravel Auth + redirect للضيوف</li>
        <li>✅ Middleware role للصلاحيات</li>
        <li>✅ CSRF — Laravel افتراضياً</li>
        <li>✅ Hashing كلمات المرور</li>
        <li>✅ Eloquent + Validation ضد SQL Injection</li>
        <li>⚠️ كلمات مرور افتراضية في Seeder</li>
        <li>⚠️ لا 2FA</li>
        <li>⚠️ لا rate limiting على login</li>
    </ul>

    <h3>4.5 تحليل الأداء</h3>
    <ul>
        <li>Cache لإحصائيات Dashboard (300 ثانية)</li>
        <li>Pagination (10–20 سجل/صفحة)</li>
        <li>Indexes مخصصة في migration add_performance_indexes</li>
        <li>Eager loading (with()) في الاستعلامات الرئيسية</li>
        <li>PDF محدود بـ 500 صف</li>
    </ul>

    <div class="page-break"></div>

    
    <h2>5. مرحلة التصميم</h2>

    <h3>5.1 تصميم المعمارية</h3>
    <p><strong>نمط:</strong> Monolithic MVC — مناسب لحجم المشروع الحالي.</p>
    <ul>
        <li>app/Http/Controllers/ — 8 controllers</li>
        <li>app/Http/Middleware/ — EnsureRole</li>
        <li>app/Models/ — 5 models</li>
        <li>app/Services/ — AidRules, PdfExport</li>
        <li>resources/views/ — Blade templates (RTL)</li>
        <li>database/migrations/ — Schema evolution</li>
        <li>config/aid.php — Business config</li>
    </ul>

    <h3>5.2 تصميم واجهة المستخدم</h3>
    <ul>
        <li>RTL كامل (lang=ar dir=rtl)</li>
        <li>Sidebar ثابت + تصميم Glassmorphism</li>
        <li>Responsive مع قائمة جوال</li>
        <li>Fallback: Tailwind CDN إذا لم يُبنَ Vite</li>
        <li>صفحات: login, dashboard, CRUD لكل وحدة, تقارير, QR</li>
    </ul>

    <h3>5.3 تصميم تدفق التوزيع</h3>
    <ol>
        <li>الموزّع يرسل POST (عائلة + صنف + كمية + تاريخ)</li>
        <li>Validation على المدخلات</li>
        <li>AidRules يتحقق من الحد الشهري</li>
        <li>إذا تجاوز الحد → redirect + error</li>
        <li>إذا ضمن الحد → transaction + lockForUpdate</li>
        <li>إنشاء Distribution + decrement quantity</li>
        <li>redirect + success + مسح cache الإحصائيات</li>
    </ol>

    <h3>5.4 تصميم الصلاحيات</h3>
    <ul>
        <li>guest → login فقط</li>
        <li>auth → dashboard + families (عرض) + distributions + reports</li>
        <li>Manager → users CRUD</li>
        <li>Manager + Storekeeper → warehouses, inventories, families CRUD, cancel distribution</li>
        <li>Distributor → create distribution + view</li>
    </ul>

    <div class="page-break"></div>

    
    <h2>6. مرحلة التنفيذ</h2>

    <h3>6.1 Controllers</h3>
    <ul>
        <li>AuthController — login/logout</li>
        <li>DashboardController — إحصائيات + تنبيهات</li>
        <li>WarehouseController — CRUD</li>
        <li>InventoryController — CRUD + بحث/تصفية</li>
        <li>FamilyController — CRUD + QR + show</li>
        <li>DistributionController — CRUD + AJAX search + transactions</li>
        <li>ReportController — عرض + PDF</li>
        <li>UserController — CRUD (Manager فقط)</li>
    </ul>

    <h3>6.2 Services</h3>
    <ul>
        <li>AidRules — التحقق من الحد الشهري</li>
        <li>PdfExport — mPDF مع RTL و DejaVu Sans</li>
    </ul>

    <h3>6.3 Frontend</h3>
    <ul>
        <li>Blade templates تحت resources/views/</li>
        <li>CSS مخصص في app.css + Tailwind</li>
        <li>JavaScript مدمج في Blade (بحث AJAX للتوزيع)</li>
    </ul>

    <h3>6.4 قاعدة البيانات</h3>
    <ul>
        <li>8 migrations (users, cache, jobs, warehouses, families, inventories, distributions, indexes, roles)</li>
        <li>DatabaseSeeder — 3 مستخدمين + بيانات تجريبية (مخازن غزة)</li>
        <li>BulkDemoSeeder — بيانات إضافية للعرض</li>
    </ul>

    <h3>6.5 الإعداد والنشر</h3>
    <p><strong>الأوامر:</strong> composer install → php artisan migrate → php artisan db:seed → npm install && npm run build</p>
    <table>
        <thead><tr><th>الدور</th><th>البريد</th><th>كلمة المرور</th></tr></thead>
        <tbody>
            <tr><td>مدير</td><td>admin@aid.local</td><td>password</td></tr>
            <tr><td>أمين مخزن</td><td>store@aid.local</td><td>password</td></tr>
            <tr><td>موزّع</td><td>dist@aid.local</td><td>password</td></tr>
        </tbody>
    </table>

    <div class="page-break"></div>

    
    <h2>7. الاستنتاجات — التطوير المستقبلي والاختبار</h2>

    <h3>7.1 نقاط القوة</h3>
    <ul>
        <li>بنية Laravel واضحة وقابلة للصيانة</li>
        <li>قواعد أعمال مهمة (حد شهري، transactions، إرجاع مخزون)</li>
        <li>دعم عربي كامل (RTL + PDF + واجهة)</li>
        <li>RBAC عملي لثلاثة أدوار</li>
        <li>Indexes و caching للأداء</li>
        <li>توثيق نشر (DEPLOYMENT.md, HOSTING.md)</li>
    </ul>

    <h3>7.2 فجوات حالية</h3>
    <table>
        <thead><tr><th>الفجوة</th><th>التأثير</th><th>الأولوية</th></tr></thead>
        <tbody>
            <tr><td>اختبارات شبه معدومة</td><td>ExampleTest فقط</td><td>عالية</td></tr>
            <tr><td>عتبة المخزون hardcoded</td><td>صعوبة التخصيص</td><td>متوسطة</td></tr>
            <tr><td>لا audit log</td><td>صعوبة المساءلة</td><td>متوسطة</td></tr>
            <tr><td>لا API / mobile</td><td>محدودية الوصول الميداني</td><td>متوسطة</td></tr>
            <tr><td>لا تصدير CSV</td><td>تقارير كبيرة</td><td>متوسطة</td></tr>
            <tr><td>كلمات مرور افتراضية</td><td>خطر أمني</td><td>عالية</td></tr>
            <tr><td>لا rate limiting</td><td>Brute force</td><td>متوسطة</td></tr>
        </tbody>
    </table>

    <h3>7.3 خطة تطوير مقترحة</h3>
    <p><strong>المرحلة 1 — جودة واستقرار:</strong> Feature tests، Unit tests لـ AidRules، نقل عتبة المخزون إلى config، Rate limiting، إجبار تغيير كلمة المرور.</p>
    <p><strong>المرحلة 2 — وظائف:</strong> Audit log، تصدير CSV، إشعارات email/SMS، مسح QR بالكاميرا.</p>
    <p><strong>المرحلة 3 — توسّع:</strong> REST API + موبايل، Multi-tenancy، Dashboard analytics، Queue jobs للتقارير.</p>

    <h3>7.4 خطة الاختبار</h3>
    <p><strong>اختبارات آلية (PHPUnit):</strong></p>
    <ul>
        <li>test_manager_can_create_warehouse()</li>
        <li>test_distributor_cannot_delete_inventory()</li>
        <li>test_distribution_decrements_stock()</li>
        <li>test_monthly_limit_blocks_excess_distributions()</li>
        <li>test_cancel_distribution_restores_stock()</li>
        <li>test_pdf_low_stock_returns_200()</li>
    </ul>

    <p><strong>اختبار يدوي (Checklist):</strong></p>
    <table>
        <thead><tr><th>السيناريو</th><th>النتيجة المتوقعة</th></tr></thead>
        <tbody>
            <tr><td>تسجيل دخول بكل دور</td><td>وصول حسب الصلاحيات</td></tr>
            <tr><td>موزّع يحاول حذف مخزون</td><td>403</td></tr>
            <tr><td>توزيع بكمية &gt; المتوفر</td><td>رسالة خطأ</td></tr>
            <tr><td>3 توزيعات لنفس العائلة (حد=2)</td><td>رفض الثالث</td></tr>
            <tr><td>إلغاء توزيع</td><td>عودة الكمية للمخزون</td></tr>
            <tr><td>بحث عائلة بـ QR</td><td>نتائج صحيحة</td></tr>
            <tr><td>PDF مخزون منخفض</td><td>ملف عربي RTL</td></tr>
            <tr><td>Dashboard بعد توزيع</td><td>تحديث الإحصائيات</td></tr>
        </tbody>
    </table>

    <p><strong>اختبار أداء:</strong> 1000+ عائلة + 10000+ توزيع — Load test على /distributions/search/*</p>
    <p><strong>اختبار أمني:</strong> CSRF، IDOR، SQL injection، XSS في special_needs</p>

    <div class="summary-box">
        <h3 style="margin-top:0;">ملخص تنفيذي</h3>
        <p><strong>AidDistribution</strong> نظام Laravel 13 متكامل لإدارة توزيع المساعدات، يغطي المخازن والمخزون والعائلات والتوزيعات والتقارير، مع RBAC وقواعد أعمال (حد شهري، transactions، QR). التصميم Monolithic MVC مناسب للحجم الحالي، والواجهة عربية بالكامل. أهم توصية: بناء طبقة اختبارات Feature/Unit قبل إضافة ميزات جديدة.</p>
    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\aiddistribution-2\resources\views\reports\pdf-project-analysis.blade.php ENDPATH**/ ?>