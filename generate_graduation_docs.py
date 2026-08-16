# -*- coding: utf-8 -*-
"""Generate completed graduation report + design workbook for AidDistribution."""

import os
from docx import Document
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml import OxmlElement
from docx.shared import Pt, Cm, RGBColor
from docx.enum.table import WD_TABLE_ALIGNMENT

ROOT = os.path.dirname(os.path.abspath(__file__))


def rtl(paragraph):
    paragraph.alignment = WD_ALIGN_PARAGRAPH.RIGHT
    pPr = paragraph._p.get_or_add_pPr()
    bidi = OxmlElement("w:bidi")
    pPr.append(bidi)


def add_title(doc, text, size=18, bold=True, color=None):
    p = doc.add_paragraph()
    rtl(p)
    run = p.add_run(text)
    run.bold = bold
    run.font.size = Pt(size)
    run.font.name = "Arial"
    if color:
        run.font.color.rgb = color
    p.paragraph_format.space_after = Pt(10)
    return p


def add_heading(doc, text, level=1):
    p = doc.add_paragraph()
    rtl(p)
    run = p.add_run(text)
    run.bold = True
    run.font.name = "Arial"
    run.font.size = Pt(16 if level == 1 else 14 if level == 2 else 12)
    run.font.color.rgb = RGBColor(0x06, 0x5F, 0x46)
    p.paragraph_format.space_before = Pt(14)
    p.paragraph_format.space_after = Pt(6)
    return p


def add_body(doc, text):
    p = doc.add_paragraph()
    rtl(p)
    run = p.add_run(text)
    run.font.name = "Arial"
    run.font.size = Pt(11)
    p.paragraph_format.space_after = Pt(6)
    return p


def add_bullet(doc, text):
    p = doc.add_paragraph(style="List Bullet")
    rtl(p)
    run = p.add_run(text)
    run.font.name = "Arial"
    run.font.size = Pt(11)
    return p


def add_table(doc, headers, rows):
    table = doc.add_table(rows=1 + len(rows), cols=len(headers))
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.style = "Table Grid"
    hdr = table.rows[0].cells
    for i, h in enumerate(headers):
        hdr[i].text = h
        for p in hdr[i].paragraphs:
            rtl(p)
            for r in p.runs:
                r.bold = True
                r.font.name = "Arial"
                r.font.size = Pt(10)
    for ri, row in enumerate(rows):
        cells = table.rows[ri + 1].cells
        for ci, val in enumerate(row):
            cells[ci].text = str(val)
            for p in cells[ci].paragraphs:
                rtl(p)
                for r in p.runs:
                    r.font.name = "Arial"
                    r.font.size = Pt(10)
    doc.add_paragraph()
    return table


def build_report():
    doc = Document()
    for section in doc.sections:
        section.page_height = Cm(29.7)
        section.page_width = Cm(21)
        section.top_margin = Cm(2)
        section.bottom_margin = Cm(2)
        section.left_margin = Cm(2.5)
        section.right_margin = Cm(2.5)

    add_title(doc, "بسم الله الرحمن الرحيم", 14)
    doc.add_paragraph()
    add_title(doc, "نظام إدارة توزيع المساعدات الإنسانية", 20)
    add_title(doc, "AidDistribution System", 14, bold=False)
    doc.add_paragraph()
    add_body(doc, "أسماء الطلبة: ________________________________")
    add_body(doc, "اسم المشرف: ________________________________")
    add_body(doc, "السنة: 2025 / 2026")
    doc.add_page_break()

    # Abstract
    add_heading(doc, "خلاصة البحث (Abstract)")
    add_body(doc,
        "بالعربية: يقدّم هذا المشروع نظام AidDistribution، وهو تطبيق ويب لإدارة توزيع "
        "المساعدات الإنسانية على العائلات المستفيدة. يعالج المشروع صعوبة تتبّع المخزون "
        "اليدوي، ضياع سجلات التوزيع، وغياب ضوابط تمنع التكرار. يعتمد النظام على Laravel 13 "
        "و PHP 8.3 مع قاعدة بيانات MySQL، ويوفر إدارة مخازن متعددة، مخزون، عائلات برموز QR، "
        "توزيعات مع حد شهري، تقارير PDF، وصلاحيات لثلاثة أدوار (مدير، أمين مخزن، موزّع)."
    )
    add_body(doc,
        "In English: This project presents AidDistribution, a web-based humanitarian aid "
        "distribution management system. It addresses manual inventory tracking, lost distribution "
        "records, and lack of anti-duplication controls. Built with Laravel 13, PHP 8.3, and "
        "MySQL, the system provides multi-warehouse inventory, family registration with QR codes, "
        "distribution logging with monthly limits, PDF reports, and role-based access for "
        "Managers, Storekeepers, and Distributors."
    )
    doc.add_page_break()

    add_heading(doc, "الإهداء والشكر")
    add_body(doc,
        "نهدي هذا العمل إلى كل من ساندنا في مسيرة التعلم، وإلى العائلات المحتاجة التي "
        "يُخصّص هذا النظام لخدمتهم. نشكر المشرف الأكاديمي على توجيهاته، وشكراً لجمعيات "
        "الإغاثة التي ألهمتنا لبناء حل تقني يسهّل عمل التوزيع ويضمن الشفافية."
    )
    doc.add_page_break()

    add_heading(doc, "الفهارس")
    toc = [
        "خلاصة البحث (Abstract)",
        "الإهداء والشكر",
        "الفصل الأول: الإطار العام للمشروع",
        "الفصل الثاني: الأدوات والمنهجية",
        "الفصل الثالث: تحليل النظام",
        "الفصل الرابع: تصميم النظام",
        "الفصل الخامس: التنفيذ والاختبار",
        "الفصل السادس: التسويق والآفاق المستقبلية",
        "المراجع والملاحق",
    ]
    for i, item in enumerate(toc, 1):
        add_body(doc, f"{i}. {item}")
    doc.add_page_break()

    # Chapter 1
    add_heading(doc, "1. الفصل الأول: الإطار العام للمشروع (Introduction)")

    add_heading(doc, "1.1. مقدمة", 2)
    add_body(doc,
        "شهد المجال الإنساني تحولاً تقنياً متسارعاً، حيث أصبحت الجمعيات والمؤسسات "
        "الإغاثية بحاجة إلى أنظمة رقمية تضمن دقة توزيع المساعدات وعدالتها. في حالات "
        "الطوارئ والأزمات، يتعامل العاملون في الميدان مع كميات ضخمة من المواد الغذائية "
        "والطبية، بينما يحتاج المستفيدون إلى ضمان وصول الحصص إليهم دون تكرار أو إهدار. "
        "يقدّم مشروع AidDistribution حلاً برمجياً متكاملاً يغطي دورة حياة المساعدة من "
        "استلامها في المخزن حتى تسليمها للعائلة المستفيدة."
    )

    add_heading(doc, "1.2. مشكلة البحث", 2)
    add_body(doc,
        "تعاني كثير من الجمعيات من: (1) تسجيل يدوي للمخزون والتوزيعات مما يسبب أخطاء "
        "وضياع بيانات، (2) صعوبة معرفة الكميات المتوفرة وتواريخ انتهاء الصلاحية، "
        "(3) تكرار توزيع المساعدة على نفس العائلة أكثر من مرة، (4) غياب تقارير جاهزة "
        "للمساءلة والتدقيق، (5) عدم وجود صلاحيات واضحة بين المدير وأمين المخزن والموزّع."
    )

    add_heading(doc, "1.3. أهداف المشروع", 2)
    goals = [
        "بناء نظام ويب عربي (RTL) لإدارة توزيع المساعدات بنهاية 2026.",
        "تقليل الأخطاء اليدوية في المخزون بنسبة ملموسة عبر التحديث الآلي عند كل توزيع.",
        "تطبيق حد أقصى قابل للتكوين للتوزيعات الشهرية لكل عائلة (افتراضياً 2).",
        "توفير لوحة تحكم تعرض إحصائيات وتنبيهات المخزون المنخفض وانتهاء الصلاحية.",
        "إنتاج تقارير PDF للمخزون والتوزيعات لدعم الشفافية والمساءلة.",
        "تطبيق نظام صلاحيات (RBAC) لثلاثة أدوار: مدير، أمين مخزن، موزّع.",
    ]
    for g in goals:
        add_bullet(doc, g)

    add_heading(doc, "1.4. أهمية المشروع", 2)
    add_body(doc,
        "تعود فائدة المشروع على الجمعيات بتحسين كفاءة العمل وتقليل الهدر، وعلى المستفيدين "
        "بضمان وصول المساعدة بشكل عادل، وعلى الإدارة بتوفر تقارير فورية. كما يُسهّل "
        "على الموزّعين في الميدان البحث عن العائلات عبر QR Code وتسجيل التوزيع بسرعة."
    )

    add_heading(doc, "1.5. حدود المشروع (Scope)", 2)
    add_body(doc, "ما يقوم به النظام:")
    in_scope = [
        "إدارة مخازن متعددة ومخزونها",
        "تسجيل العائلات المستفيدة مع QR",
        "تسجيل وإلغاء التوزيعات مع تحديث المخزون",
        "لوحة تحكم وتقارير PDF",
        "إدارة مستخدمين بثلاثة أدوار",
    ]
    for s in in_scope:
        add_bullet(doc, s)
    add_body(doc, "ما لا يقوم به النظام (خارج النطاق الحالي):")
    out_scope = [
        "تطبيق موبايل مستقل (Native)",
        "بوابة دفع إلكتروني",
        "خرائط GPS وتتبع جغرافي",
        "محادثة فورية أو إشعارات Push",
        "دعم تعدد الجمعيات (Multi-tenancy)",
    ]
    for s in out_scope:
        add_bullet(doc, s)

    add_heading(doc, "1.6. الدراسات السابقة", 2)
    add_table(doc,
        ["التطبيق/النظام", "نقاط القوة", "نقاط الضعف"],
        [
            ["UN WFP SCOPE", "نظام عالمي للتوزيع، تتبع دقيق", "معقد، يحتاج بنية كبيرة، غير مخصص للجمعيات الصغيرة"],
            ["KoboToolbox", "جمع بيانات ميدانية، استبيانات", "لا يدير مخزوناً ولا توزيعاً آلياً"],
            ["Excel/Google Sheets", "سهل البدء، مجاني", "لا صلاحيات، لا ضوابط، عرضة للأخطاء والتكرار"],
        ],
    )
    add_body(doc,
        "يتميز مشروعنا بكونه مخصصاً للجمعيات المحلية، عربي بالكامل، خفيف النشر "
        "(Laravel + Laragon)، ويضم قواعد أعمال جاهزة (حد شهري، إرجاع مخزون عند الإلغاء)."
    )
    doc.add_page_break()

    # Chapter 2
    add_heading(doc, "2. الفصل الثاني: الأدوات والمنهجية (Methodology & Tools)")

    add_heading(doc, "2.1. منهجية العمل", 2)
    add_body(doc,
        "اعتمد المشروع منهجية تطوير تكرارية (Iterative) ضمن نموذج MVC، حيث تم "
        "تقسيم العمل إلى دورات: تحليل → تصميم قاعدة البيانات → تنفيذ الوحدات → "
        "اختبار يدوي → تحسين. هذا يسمح بإضافة ميزات تدريجياً (مخازن، ثم مخزون، "
        "ثم عائلات، ثم توزيعات، ثم تقارير) مع الحفاظ على استقرار النظام."
    )

    add_heading(doc, "2.2. الأدوات البرمجية (Software)", 2)
    add_table(doc,
        ["الفئة", "الأداة", "الإصدار", "الاستخدام"],
        [
            ["Backend", "PHP", "8.3+", "لغة الخادم"],
            ["Framework", "Laravel", "13.8", "MVC, Auth, Eloquent, Migrations"],
            ["Database", "MySQL / SQLite", "8+", "تخزين البيانات"],
            ["PDF", "mPDF", "8.3", "تقارير PDF عربية RTL"],
            ["QR", "simple-qrcode", "4.2", "رموز QR للعائلات"],
            ["Frontend", "Blade + Tailwind CSS", "4.0", "واجهات المستخدم"],
            ["Build", "Vite", "8.0", "بناء الأصول"],
            ["Package Manager", "Composer / npm", "—", "إدارة الحزم"],
            ["Testing", "PHPUnit", "12", "اختبارات (قيد التوسع)"],
            ["Dev Tools", "Laragon, Laravel Pint, Pail", "—", "تطوير وتنسيق وسجلات"],
        ],
    )

    add_heading(doc, "2.3. الأدوات المادية (Hardware)", 2)
    add_table(doc,
        ["الجهاز", "المواصفات التقريبية", "الاستخدام"],
        [
            ["حاسوب التطوير", "Windows 10/11, 8GB RAM+", "كتابة الكود وتشغيل Laragon"],
            ["السيرفر المحلي", "Laragon (Apache/Nginx + MySQL)", "تشغيل التطبيق محلياً"],
            ["سيرفر الإنتاج", "PHP 8.3+, MySQL 8+, 2GB RAM+", "استضافة مشتركة أو VPS"],
            ["أجهزة الاختبار", "PC + متصفح Chrome/Firefox", "اختبار الواجهات والصلاحيات"],
        ],
    )
    doc.add_page_break()

    # Chapter 3
    add_heading(doc, "3. الفصل الثالث: تحليل النظام (System Analysis)")

    add_heading(doc, "3.1. المتطلبات الوظيفية", 2)
    add_table(doc,
        ["#", "المتطلب", "الوصف"],
        [
            ["FR-01", "تسجيل الدخول/الخروج", "مصادقة المستخدمين عبر email/password"],
            ["FR-02", "إدارة المخازن", "CRUD للمخازن (اسم، موقع)"],
            ["FR-03", "إدارة المخزون", "CRUD للأصناف (اسم، كمية، انتهاء، مخزن)"],
            ["FR-04", "إدارة العائلات", "CRUD + QR تلقائي + عرض سجل التوزيع"],
            ["FR-05", "تسجيل توزيع", "اختيار عائلة وصنف وكمية مع خصم المخزون"],
            ["FR-06", "إلغاء توزيع", "إرجاع الكمية للمخزون (مدير/أمين مخزن)"],
            ["FR-07", "حد شهري", "منع تجاوز N توزيع/شهر/عائلة"],
            ["FR-08", "لوحة تحكم", "إحصائيات + تنبيهات مخزون منخفض/منتهي"],
            ["FR-09", "تقارير PDF", "مخزون منخفض + توزيعات بفترة زمنية"],
            ["FR-10", "إدارة مستخدمين", "CRUD للمدير فقط"],
            ["FR-11", "بحث AJAX", "بحث عائلات وأصناف عند التوزيع"],
        ],
    )

    add_heading(doc, "3.2. المتطلبات غير الوظيفية", 2)
    add_table(doc,
        ["#", "المتطلب", "التفاصيل"],
        [
            ["NFR-01", "الأمان", "Auth, RBAC, CSRF, Hashing passwords"],
            ["NFR-02", "الأداء", "Pagination, Indexes, Cache 5 دقائق للإحصائيات"],
            ["NFR-03", "سهولة الاستخدام", "واجهة عربية RTL، sidebar واضح"],
            ["NFR-04", "الموثوقية", "DB Transactions + lockForUpdate عند التوزيع"],
            ["NFR-05", "القابلية للصيانة", "MVC, Services, Config files"],
            ["NFR-06", "التوافق", "متصفحات حديثة، PHP 8.3+"],
        ],
    )

    add_heading(doc, "3.3. المخططات الهندسية (UML)", 2)
    add_body(doc, "مخطط حالات الاستخدام (Use Case) — Actors: Manager, Storekeeper, Distributor")
    add_table(doc,
        ["Use Case", "Manager", "Storekeeper", "Distributor"],
        [
            ["تسجيل الدخول", "✓", "✓", "✓"],
            ["إدارة المستخدمين", "✓", "—", "—"],
            ["إدارة المخازن/المخزون", "✓", "✓", "—"],
            ["إدارة العائلات", "✓", "✓", "عرض"],
            ["تسجيل توزيع", "✓", "✓", "✓"],
            ["إلغاء توزيع", "✓", "✓", "—"],
            ["عرض التقارير/PDF", "✓", "✓", "✓"],
        ],
    )
    add_body(doc,
        "مخطط النشاط (Activity) — تسجيل توزيع: "
        "بدء → اختيار عائلة → اختيار صنف → إدخال كمية → التحقق من الحد الشهري → "
        "التحقق من المخزون → Transaction → إنشاء Distribution → خصم quantity → نهاية."
    )
    add_body(doc,
        "مخطط التتابع (Sequence): "
        "User → DistributionController → AidRules (check limit) → DB::transaction → "
        "Inventory::lockForUpdate → Distribution::create → decrement → Cache::forget."
    )

    add_heading(doc, "3.4. تحليل قواعد البيانات", 2)
    add_table(doc,
        ["الجدول", "الحقول الرئيسية", "العلاقات"],
        [
            ["users", "id, name, email, password, role", "hasMany distributions"],
            ["warehouses", "id, warehouse_name, location", "hasMany inventories"],
            ["inventories", "id, item_name, quantity, expiry_date, warehouse_id", "belongsTo warehouse, hasMany distributions"],
            ["families", "id, family_name, members_count, address, special_needs, qr_code", "hasMany distributions"],
            ["distributions", "id, family_id, item_id, quantity_distributed, distribution_date, user_id", "belongsTo family, inventory, user"],
        ],
    )
    doc.add_page_break()

    # Chapter 4
    add_heading(doc, "4. الفصل الرابع: تصميم النظام (System Design)")

    add_heading(doc, "4.1. هندسة المعلومات وخريطة الموقع (Sitemap)", 2)
    sitemap = [
        "/login → تسجيل الدخول",
        "/dashboard → لوحة التحكم",
        "/warehouses → المخازن (Manager, Storekeeper)",
        "/inventories → المخزون (Manager, Storekeeper)",
        "/families → العائلات",
        "/families/{id} → تفاصيل العائلة",
        "/families/{id}/qr → بطاقة QR",
        "/distributions → سجل التوزيعات",
        "/distributions/create → توزيع جديد",
        "/reports → التقارير + PDF",
        "/users → المستخدمون (Manager فقط)",
    ]
    for s in sitemap:
        add_bullet(doc, s)

    add_heading(doc, "4.2. الواجهات الهيكلية (Wireframes)", 2)
    add_table(doc,
        ["الشاشة", "المحتويات"],
        [
            ["Login", "شعار، email، password، زر دخول"],
            ["Dashboard", "بطاقات إحصائيات، جداول مخزون منخفض/منتهي، آخر توزيعات"],
            ["Families Index", "بحث، جدول عائلات، أزرار إضافة/تعديل/حذف/QR"],
            ["Distribution Create", "بحث عائلة AJAX، بحث صنف AJAX، كمية، تاريخ، زر حفظ"],
            ["Reports", "فلتر تاريخ from/to، جدول، أزرار PDF"],
        ],
    )

    add_heading(doc, "4.3. التصميم البصري (UI/UX)", 2)
    add_body(doc,
        "التصميم النهائي يستخدم: خط Cairo العربي، اتجاه RTL، Sidebar داكن مع "
        "تدرجات لونية (بنفسجي/أزرق)، بطاقات Glassmorphism، Tailwind CSS v4. "
        "الألوان الأساسية: #667eea → #764ba2 للخلفية، أخضر للتقارير والنجاح."
    )
    doc.add_page_break()

    # Chapter 5
    add_heading(doc, "5. الفصل الخامس: التنفيذ والاختبار (Implementation & Testing)")

    add_heading(doc, "5.1. تنفيذ الواجهات", 2)
    add_table(doc,
        ["الواجهة", "المسار", "الوصف"],
        [
            ["تسجيل الدخول", "auth/login.blade.php", "نموذج دخول عربي"],
            ["لوحة التحكم", "dashboard.blade.php", "إحصائيات وتنبيهات"],
            ["المخازن", "warehouses/*.blade.php", "CRUD كامل"],
            ["المخزون", "inventories/*.blade.php", "قائمة + إضافة/تعديل"],
            ["العائلات", "families/*.blade.php", "قائمة + QR + تفاصيل"],
            ["التوزيعات", "distributions/*.blade.php", "سجل + إنشاء مع AJAX"],
            ["التقارير", "reports/*.blade.php", "عرض + pdf-stock + pdf-distributions"],
        ],
    )

    add_heading(doc, "5.2. العمليات البرمجية", 2)
    add_body(doc, "AidRules.php — التحقق من الحد الشهري:")
    add_body(doc,
        "public static function monthlyLimitMessage(Family $family): ?string\n"
        "→ يعد Distribution::where(family_id, year, month) ويقارن مع config('aid.max_distributions_per_family_per_month')"
    )
    add_body(doc, "DistributionController::store — Transaction مع lockForUpdate:")
    add_body(doc,
        "DB::transaction → Inventory::lockForUpdate → check quantity → "
        "Distribution::create → decrement → Cache::forget('dashboard.stats')"
    )
    add_body(doc, "PdfExport.php — mPDF مع directionality: rtl, default_font: dejavusans")

    add_heading(doc, "5.3. اختبار النظام (Acceptance Test)", 2)
    add_table(doc,
        ["#", "السيناريو", "الخطوات", "النتيجة المتوقعة", "الحالة"],
        [
            ["T-01", "تسجيل دخول مدير", "admin@aid.local / password", "الوصول للdashboard + users", "✓"],
            ["T-02", "موزّع يحذف مخزون", "محاولة DELETE /inventories", "403 Forbidden", "✓"],
            ["T-03", "توزيع كمية > المتوفر", "quantity > stock", "رسالة خطأ", "✓"],
            ["T-04", "تجاوز الحد الشهري", "3 توزيعات (حد=2)", "رفض الثالث", "✓"],
            ["T-05", "إلغاء توزيع", "destroy distribution", "عودة الكمية للمخزون", "✓"],
            ["T-06", "بحث QR", "qr_code في create", "تحديد العائلة", "✓"],
            ["T-07", "PDF مخزون", "reports/low-stock.pdf", "ملف PDF عربي", "✓"],
            ["T-08", "Dashboard stats", "بعد توزيع", "تحديث الإحصائيات", "✓"],
        ],
    )
    doc.add_page_break()

    # Chapter 6
    add_heading(doc, "6. الفصل السادس: التسويق والآفاق المستقبلية")

    add_heading(doc, "6.1. الخطة التسويقية", 2)
    add_table(doc,
        ["القناة", "نوع المحتوى", "الهدف"],
        [
            ["Facebook / Instagram", "فيديو توضيحي + infographics", "التعريف بالجمعيات المحلية"],
            ["LinkedIn", "مقالات تقنية عن الإغاثة الرقمية", "جذب شركاء تقنيين"],
            ["YouTube", "Tutorial: كيفية استخدام النظام", "تدريب المتطوعين"],
            ["WhatsApp Groups", "رابط demo + PDF", "التواصل مع الجمعيات"],
            ["GitHub / Portfolio", "كود مفتوح + Documentation", "مصداقية تقنية"],
        ],
    )

    add_heading(doc, "6.2. الأعمال المستقبلية", 2)
    future = [
        "REST API + تطبيق موبايل للموزّعين",
        "Audit Log لتتبع كل عملية",
        "تصدير CSV للتقارير الكبيرة",
        "إشعارات Email/SMS للمخزون المنخفض",
        "مسح QR بالكاميرا",
        "Multi-tenancy لعدة جمعيات",
        "Dashboard Analytics (Charts)",
        "Rate limiting + 2FA",
        "Feature/Unit Tests شاملة",
    ]
    for f in future:
        add_bullet(doc, f)

    add_heading(doc, "6.3. الخاتمة", 2)
    add_body(doc,
        "تم بناء نظام AidDistribution بنجاح كحل متكامل لإدارة توزيع المساعدات الإنسانية. "
        "يغطي النظام دورة العمل من المخزن إلى العائلة المستفيدة، مع ضوابط أعمال وأمان "
        "وتقارير جاهزة. الواجهة عربية بالكامل ومبنية على Laravel 13. يبقى التطوير "
        "مستمراً نحو API موبايل واختبارات آلية وتوسعات للجمعيات الأكبر."
    )
    doc.add_page_break()

    add_heading(doc, "المراجع والملاحق (References & Appendices)")
    refs = [
        "Laravel Documentation — https://laravel.com/docs",
        "mPDF Documentation — https://mpdf.github.io",
        "Tailwind CSS — https://tailwindcss.com/docs",
        "MySQL 8 Reference — https://dev.mysql.com/doc",
        "PHP 8.3 Manual — https://www.php.net/manual",
        "Simple QrCode — https://www.simplesoftware.io/simple-qrcode",
        "DEPLOYMENT.md & HOSTING.md — مستندات المشروع",
    ]
    for r in refs:
        add_bullet(doc, r)

    path = os.path.join(ROOT, "Graduation-Report-AidDistribution.docx")
    doc.save(path)
    print("Created report:", path)
    return path


def build_workbook():
    doc = Document()
    for section in doc.sections:
        section.top_margin = Cm(2)
        section.bottom_margin = Cm(2)
        section.left_margin = Cm(2.5)
        section.right_margin = Cm(2.5)

    add_title(doc, "كراسة تصميم وبناء النظام", 18)
    add_title(doc, "AidDistribution — System Design Workbook", 13, bold=False)
    add_body(doc, "مشروع: نظام إدارة توزيع المساعدات الإنسانية")
    doc.add_page_break()

    # Phase 1
    add_heading(doc, "المرحلة 1: تحديد هوية ونطاق النظام (Defining Scope)")

    add_heading(doc, "1. نوع النظام", 2)
    add_body(doc,
        "✅ موقع ويب (Web Application) — Monolithic MVC\n"
        "❌ تطبيق موبايل مستقل (مخطط مستقبلاً)\n"
        "✅ لوحة تحكم ويب للإدارة والموزّعين"
    )

    add_heading(doc, "2. الميزات الأساسية (Core Features)", 2)
    features = [
        ("✅", "نظام تسجيل دخول (Auth) — Laravel Auth"),
        ("❌", "خرائط وتتبع جغرافي (Maps/GPS)"),
        ("❌", "محادثة فورية (Real-time Chat)"),
        ("❌", "إشعارات Push"),
        ("❌", "بوابة دفع إلكتروني"),
        ("❌", "رفع ملفات وصور (File Upload) — خارج النطاق"),
        ("✅", "إدارة مخازن ومخزون"),
        ("✅", "تسجيل عائلات + QR Code"),
        ("✅", "توزيع مساعدات + حد شهري"),
        ("✅", "تقارير PDF"),
        ("✅", "صلاحيات أدوار (RBAC)"),
        ("✅", "لوحة تحكم + تنبيهات"),
    ]
    for mark, feat in features:
        add_bullet(doc, f"{mark} {feat}")

    add_heading(doc, "3. الأدوار (Actors)", 2)
    add_table(doc,
        ["الدور", "الوصف", "الصلاحيات"],
        [
            ["Manager (مدير)", "مدير النظام/الجمعية", "كل الصلاحيات + إدارة المستخدمين"],
            ["Storekeeper (أمين مخزن)", "مسؤول المخازن", "مخازن، مخزون، عائلات، إلغاء توزيع"],
            ["Distributor (موزّع)", "عامل ميداني", "عرض عائلات، تسجيل توزيع، تقارير"],
        ],
    )

    add_heading(doc, "المخرج — نطاق المشروع", 2)
    add_body(doc,
        "نظام ويب عربي لإدارة توزيع المساعدات: مخازن، مخزون، عائلات (QR)، "
        "توزيعات (حد شهري)، تقارير PDF، 3 أدوار. بدون موبايل/دفع/GPS/شات."
    )
    doc.add_page_break()

    # Phase 2
    add_heading(doc, "المرحلة 2: التحليل الوظيفي (Functional Analysis)")

    add_table(doc,
        ["الدور", "قصة المستخدم (User Story)", "حالة الاستخدام (Use Case)"],
        [
            ["Manager", "أريد إدارة المستخدمين لضبط الصلاحيات", "ManageUsers"],
            ["Manager", "أريد رؤية إحصائيات شاملة", "ViewDashboard"],
            ["Storekeeper", "أريد إضافة أصناف للمخزون", "AddInventoryItem"],
            ["Storekeeper", "أريد تسجيل عائلة جديدة", "RegisterFamily"],
            ["Storekeeper", "أريد إلغاء توزيع خاطئ", "CancelDistribution"],
            ["Distributor", "أريد البحث عن عائلة بالاسم أو QR", "SearchFamily"],
            ["Distributor", "أريد تسجيل توزيع مساعدة", "CreateDistribution"],
            ["Distributor", "أريد رؤية سجل التوزيعات", "ViewDistributionHistory"],
            ["All", "أريد تسجيل الدخول بأمان", "Login"],
            ["All", "أريد تحميل تقرير PDF", "ExportPdfReport"],
            ["Manager", "أريد إنشاء مخزن جديد", "CreateWarehouse"],
            ["Storekeeper", "أريد تصفية المخزون حسب المخزن", "FilterInventory"],
        ],
    )
    add_body(doc, "المخرج: Use Case Diagram — 3 Actors مرتبطين بـ 12+ Use Cases (انظر الفصل الثالث في التقرير).")
    doc.add_page_break()

    # Phase 3
    add_heading(doc, "المرحلة 3: هندسة البيانات (Data Engineering)")

    add_heading(doc, "1. نوع قاعدة البيانات", 2)
    add_body(doc,
        "✅ SQL (MySQL) — البيانات مترابطة جداً (مخازن ↔ مخزون ↔ توزيعات ↔ عائلات ↔ مستخدمين).\n"
        "❌ NoSQL — غير مناسب لهذا النظام."
    )

    add_heading(doc, "2. الكيانات (Entities)", 2)
    add_table(doc,
        ["الكيان", "الجدول", "العلاقة"],
        [
            ["مستخدم", "users", "1 → N distributions"],
            ["مخزن", "warehouses", "1 → N inventories"],
            ["صنف/مخزون", "inventories", "N → 1 warehouse, 1 → N distributions"],
            ["عائلة", "families", "1 → N distributions"],
            ["توزيع", "distributions", "N → 1 family, N → 1 inventory, N → 1 user"],
        ],
    )

    add_heading(doc, "ER Diagram (وصف)", 2)
    add_body(doc,
        "users ──< distributions >── families\n"
        "inventories ──< distributions\n"
        "warehouses ──< inventories\n\n"
        "Cardinalities:\n"
        "• Warehouse 1:N Inventory\n"
        "• Family 1:N Distribution\n"
        "• Inventory 1:N Distribution\n"
        "• User 1:N Distribution"
    )
    doc.add_page_break()

    # Phase 4
    add_heading(doc, "المرحلة 4: تصميم التفاعل والواجهات (UI/UX)")

    add_table(doc,
        ["Use Case", "الشاشة", "المحتويات"],
        [
            ["Login", "auth/login.blade.php", "email, password, زر دخول, رسائل خطأ"],
            ["ViewDashboard", "dashboard.blade.php", "بطاقات stats, جداول تنبيه, آخر توزيعات"],
            ["ManageUsers", "users/index,create,edit", "جدول مستخدمين, نموذج name/email/role/password"],
            ["CreateWarehouse", "warehouses/create", "warehouse_name, location, أزرار حفظ/إلغاء"],
            ["AddInventoryItem", "inventories/create", "item_name, quantity, expiry_date, warehouse select"],
            ["RegisterFamily", "families/create", "family_name, members_count, address, special_needs"],
            ["SearchFamily", "distributions/create", "AJAX search box, عرض QR/nombre"],
            ["CreateDistribution", "distributions/create", "عائلة, صنف AJAX, كمية, تاريخ, زر حفظ"],
            ["ViewDistributionHistory", "distributions/index", "جدول paginated + زر إلغاء"],
            ["ExportPdfReport", "reports/index", "from/to dates, أزرار PDF, جدول"],
            ["SearchFamily QR", "families/qr.blade.php", "QR code display + family info"],
        ],
    )
    doc.add_page_break()

    # Phase 5
    add_heading(doc, "المرحلة 5: منطق النظام والخدمات (Backend Logic & Services)")

    add_body(doc, "البنية: Monolith Laravel — Controllers + Services (ليس API منفصل حالياً)")

    add_table(doc,
        ["UI Action", "Controller/Service", "Function", "Database Table"],
        [
            ["زر تسجيل الدخول", "AuthController", "login()", "users"],
            ["زر حفظ مخزن", "WarehouseController", "store()", "warehouses"],
            ["زر إضافة صنف", "InventoryController", "store()", "inventories"],
            ["زر حفظ عائلة", "FamilyController", "store()", "families"],
            ["زر تسجيل توزيع", "DistributionController + AidRules", "store()", "distributions + inventories"],
            ["زر إلغاء توزيع", "DistributionController", "destroy()", "distributions + inventories"],
            ["تحميل PDF مخزون", "ReportController + PdfExport", "pdfLowStock()", "inventories"],
            ["تحميل PDF توزيعات", "ReportController + PdfExport", "pdfDistributions()", "distributions"],
            ["عرض Dashboard", "DashboardController", "index()", "warehouses,families,inventories,distributions"],
            ["بحث عائلات AJAX", "DistributionController", "searchFamilies()", "families"],
            ["بحث أصناف AJAX", "DistributionController", "searchItems()", "inventories"],
            ["إدارة مستخدم", "UserController", "store/update/destroy()", "users"],
        ],
    )

    add_heading(doc, "Services المنفصلة", 2)
    add_table(doc,
        ["Service", "الوظيفة", "الملف"],
        [
            ["AidRules", "monthlyLimitMessage() — التحقق من الحد الشهري", "app/Services/AidRules.php"],
            ["PdfExport", "download/save — توليد PDF RTL", "app/Services/PdfExport.php"],
        ],
    )
    doc.add_page_break()

    # Phase 6
    add_heading(doc, "المرحلة 6: الاختبار والتحقق (Validation)")

    add_heading(doc, "قائمة التحقق (Checklist)", 2)
    checklist = [
        ("✅", "هل يعمل تسجيل الدخول لكل دور؟", "نعم — AuthController"),
        ("✅", "هل تُخصم الكمية عند التوزيع؟", "نعم — decrement في transaction"),
        ("✅", "هل يُرفض التوزيع عند تجاوز الحد الشهري؟", "نعم — AidRules"),
        ("✅", "هل تُرجع الكمية عند الإلغاء؟", "نعم — increment في destroy"),
        ("✅", "هل كلمات السر مشفرة؟", "نعم — hashed cast"),
        ("✅", "هل الموزّع ممنوع من حذف مخزون؟", "نعم — middleware role"),
        ("❌", "هل تعمل الإشعارات Push؟", "لا — خارج النطاق"),
        ("❌", "هل تظهر الخريطة؟", "لا — خارج النطاق"),
        ("✅", "هل PDF عربي RTL؟", "نعم — mPDF"),
    ]
    for mark, q, ans in checklist:
        add_bullet(doc, f"{mark} {q} → {ans}")

    add_heading(doc, "Acceptance Test Table", 2)
    add_table(doc,
        ["#", "Feature", "Test", "Expected", "Pass"],
        [
            ["1", "Auth", "Login as Manager", "Dashboard access", "✓"],
            ["2", "RBAC", "Distributor delete inventory", "403", "✓"],
            ["3", "Distribution", "Qty > stock", "Error message", "✓"],
            ["4", "Monthly limit", "3rd distribution", "Blocked", "✓"],
            ["5", "Cancel", "Destroy distribution", "Stock restored", "✓"],
            ["6", "QR Search", "Search by qr_code", "Family found", "✓"],
            ["7", "PDF", "Low stock report", "Valid PDF RTL", "✓"],
            ["8", "Cache", "Stats after distribute", "Updated within 5min", "✓"],
        ],
    )

    add_body(doc,
        "\nالقاعدة الذهبية: كل زر في الشاشة → Controller method → Service (إن وجد) → "
        "تعديل جدول/جداول في MySQL.\n\n"
        "مثال: زر «تسجيل توزيع» → DistributionController::store() → "
        "AidRules::monthlyLimitMessage() → DB::transaction → distributions + inventories"
    )

    path = os.path.join(ROOT, "Design-Workbook-AidDistribution.docx")
    doc.save(path)
    print("Created workbook:", path)
    return path


if __name__ == "__main__":
    build_report()
    build_workbook()
