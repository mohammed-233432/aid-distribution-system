<?php

namespace App\Support;

class PermissionRegistry
{
    public static function roles(): array
    {
        return [
            'Manager' => [
                'label' => 'مدير النظام',
                'description' => 'إدارة كاملة للنظام والمستخدمين والإعدادات والاعتمادات.',
            ],
            'Storekeeper' => [
                'label' => 'أمين المخزن',
                'description' => 'إدارة التشغيل اليومي للمخزون والتبرعات والتوزيعات دون صلاحيات النظام الحساسة.',
            ],
            'Distributor' => [
                'label' => 'موزع ميداني',
                'description' => 'الوصول إلى العائلات وتنفيذ التوزيعات ومتابعة عملياته فقط.',
            ],
        ];
    }

    public static function groups(): array
    {
        return [
            'general' => [
                'label' => 'الوصول العام',
                'description' => 'الدخول إلى الواجهات الرئيسية للنظام.',
                'permissions' => [
                    'dashboard.view' => ['label' => 'عرض لوحة التحكم', 'hint' => 'مشاهدة الملخص والمؤشرات المسموح بها.'],
                    'activity.view' => ['label' => 'عرض سجل النشاط', 'hint' => 'مراجعة حركات المخزون وسجل التدقيق.'],
                ],
            ],
            'inventory' => [
                'label' => 'المخازن والمخزون',
                'description' => 'التحكم بالمواقع والأصناف والدفعات.',
                'permissions' => [
                    'warehouses.view' => ['label' => 'عرض المخازن', 'hint' => 'قائمة المخازن وتفاصيلها.'],
                    'warehouses.create' => ['label' => 'إضافة مخزن', 'hint' => 'إنشاء مواقع تخزين جديدة.'],
                    'warehouses.update' => ['label' => 'تعديل المخازن', 'hint' => 'تحديث الاسم والموقع.'],
                    'warehouses.delete' => ['label' => 'حذف وأرشفة المخازن', 'hint' => 'حذف المخزن غير المستخدم أو أرشفته وإعادة تفعيله مع حفظ سجله.'],
                    'inventories.view' => ['label' => 'عرض المخزون', 'hint' => 'عرض الأصناف والأرصدة والتفاصيل.'],
                    'inventories.create' => ['label' => 'إضافة صنف', 'hint' => 'تسجيل أصناف جديدة.'],
                    'inventories.update' => ['label' => 'تعديل المخزون', 'hint' => 'تحديث بيانات الصنف والرصيد.'],
                    'inventories.delete' => ['label' => 'حذف وأرشفة الأصناف', 'hint' => 'حذف غير المستخدم أو أرشفة الصنف ذي السجل واستعادته.'],
                    'inventory_batches.view' => ['label' => 'عرض الدفعات', 'hint' => 'مشاهدة دفعات المخزون والصلاحية.'],
                ],
            ],
            'operations' => [
                'label' => 'الجرد ونقل المخزون',
                'description' => 'العمليات التي تغيّر الأرصدة أو تعتمدها.',
                'permissions' => [
                    'stock_counts.view' => ['label' => 'عرض الجرد', 'hint' => 'قوائم وتفاصيل جلسات الجرد.'],
                    'stock_counts.create' => ['label' => 'فتح جرد', 'hint' => 'إنشاء جلسة جرد جديدة.'],
                    'stock_counts.update' => ['label' => 'إدخال الجرد', 'hint' => 'تعديل وإرسال جلسة الجرد.'],
                    'stock_counts.approve' => ['label' => 'اعتماد الجرد', 'hint' => 'اعتماد الفروقات وتعديل الأرصدة.'],
                    'stock_counts.delete' => ['label' => 'حذف مسودة جرد', 'hint' => 'حذف الجلسات غير المعتمدة.'],
                    'stock_transfers.view' => ['label' => 'عرض النقل', 'hint' => 'متابعة عمليات نقل المخزون.'],
                    'stock_transfers.create' => ['label' => 'إنشاء نقل', 'hint' => 'فتح طلب نقل بين مخزنين.'],
                    'stock_transfers.update' => ['label' => 'تعديل النقل', 'hint' => 'تعديل مسودة النقل.'],
                    'stock_transfers.dispatch' => ['label' => 'إرسال الشحنة', 'hint' => 'خصم الكميات من المخزن المصدر.'],
                    'stock_transfers.receive' => ['label' => 'استلام الشحنة', 'hint' => 'إضافة الكميات إلى المخزن المستلم.'],
                    'stock_transfers.cancel' => ['label' => 'إلغاء النقل', 'hint' => 'إلغاء النقل وإعادة الأرصدة عند الحاجة.'],
                    'alerts.view' => ['label' => 'عرض التنبيهات', 'hint' => 'مراقبة المخزون المنخفض والتأخير والصلاحية.'],
                    'alerts.settings' => ['label' => 'إعدادات التنبيهات', 'hint' => 'تغيير الحدود والقواعد العامة للتنبيهات.'],
                ],
            ],
            'beneficiaries' => [
                'label' => 'العائلات والتوزيعات',
                'description' => 'بيانات المستفيدين وتنفيذ عمليات المساعدة.',
                'permissions' => [
                    'families.view' => ['label' => 'عرض العائلات', 'hint' => 'البحث وعرض ملفات العائلات.'],
                    'families.create' => ['label' => 'تسجيل عائلة', 'hint' => 'إنشاء ملف مستفيد جديد.'],
                    'families.update' => ['label' => 'تعديل العائلات', 'hint' => 'تحديث بيانات المستفيدين.'],
                    'families.delete' => ['label' => 'حذف وأرشفة العائلات', 'hint' => 'حذف غير المستخدمة أو أرشفة العائلة ذات السجل واستعادتها.'],
                    'distributions.view' => ['label' => 'عرض التوزيعات', 'hint' => 'عرض سجل التوزيعات المسموح للمستخدم به.'],
                    'distributions.view_all' => ['label' => 'عرض توزيعات الجميع', 'hint' => 'بدونها يرى المستخدم توزيعاته فقط.'],
                    'distributions.create' => ['label' => 'تنفيذ توزيع', 'hint' => 'تسجيل مساعدة جديدة وصرف الكمية.'],
                    'distributions.cancel' => ['label' => 'إلغاء توزيع', 'hint' => 'إلغاء العملية وإعادة الكمية للمخزون.'],
                ],
            ],
            'funding' => [
                'label' => 'التمويل والشراكات',
                'description' => 'الجهات الداعمة والحملات والتبرعات.',
                'permissions' => [
                    'organizations.view' => ['label' => 'عرض الجهات', 'hint' => 'مشاهدة الجهات الداعمة والشركاء.'],
                    'organizations.create' => ['label' => 'إضافة جهة', 'hint' => 'تسجيل جهة مانحة أو شريكة.'],
                    'organizations.update' => ['label' => 'تعديل الجهات', 'hint' => 'تحديث بيانات الجهات والاتصالات.'],
                    'organizations.archive' => ['label' => 'أرشفة الجهات', 'hint' => 'أرشفة الجهة أو استعادتها.'],
                    'campaigns.view' => ['label' => 'عرض الحملات', 'hint' => 'مشاهدة الحملات والمشاريع.'],
                    'campaigns.create' => ['label' => 'إنشاء حملة', 'hint' => 'إنشاء حملة وربط الجهات بها.'],
                    'campaigns.update' => ['label' => 'تعديل الحملات', 'hint' => 'تحديث الخطة والميزانية والحالة.'],
                    'campaigns.archive' => ['label' => 'أرشفة الحملات', 'hint' => 'أرشفة الحملة أو استعادتها.'],
                    'donations.view' => ['label' => 'عرض التبرعات', 'hint' => 'مشاهدة التبرعات وتفاصيلها.'],
                    'donations.create' => ['label' => 'تسجيل تبرع', 'hint' => 'إضافة تعهد أو تبرع جديد.'],
                    'donations.update' => ['label' => 'تعديل التبرعات', 'hint' => 'تحديث المسودات وبياناتها.'],
                    'donations.receive' => ['label' => 'استلام التبرعات', 'hint' => 'إدخال الكميات المستلمة إلى المخزون.'],
                    'donations.archive' => ['label' => 'حذف وإلغاء التبرعات', 'hint' => 'حذف المسودة أو إلغاء التبرع المستلم مع حفظ السبب والسجل.'],
                ],
            ],
            'reports' => [
                'label' => 'التقارير والتصدير',
                'description' => 'مشاهدة التقارير أو إخراج البيانات.',
                'permissions' => [
                    'reports.view' => ['label' => 'عرض التقارير', 'hint' => 'فتح صفحة التقارير ومعاينة البيانات.'],
                    'reports.export' => ['label' => 'تصدير التقارير', 'hint' => 'تنزيل PDF وExcel وCSV.'],
                ],
            ],
            'backups' => [
                'label' => 'النسخ الاحتياطي',
                'description' => 'حماية قاعدة البيانات وتنزيل النسخ أو استعادتها.',
                'permissions' => [
                    'backups.view' => ['label' => 'عرض النسخ', 'hint' => 'مشاهدة قائمة النسخ الاحتياطية وحالتها.'],
                    'backups.create' => ['label' => 'إنشاء نسخة', 'hint' => 'إنشاء نسخة احتياطية يدوية فورًا.'],
                    'backups.download' => ['label' => 'تنزيل النسخ', 'hint' => 'تنزيل ملف قاعدة البيانات إلى جهاز آمن.'],
                    'backups.restore' => ['label' => 'استعادة نسخة', 'hint' => 'استبدال البيانات الحالية بنسخة محفوظة.'],
                    'backups.delete' => ['label' => 'حذف النسخ', 'hint' => 'حذف نسخة قديمة مع إبقاء نسخة واحدة على الأقل.'],
                ],
            ],
            'users' => [
                'label' => 'المستخدمون والصلاحيات',
                'description' => 'صلاحيات إدارية حساسة لحسابات الفريق.',
                'permissions' => [
                    'users.view' => ['label' => 'عرض المستخدمين', 'hint' => 'مشاهدة الحسابات وحالتها.'],
                    'users.create' => ['label' => 'إضافة مستخدم', 'hint' => 'إنشاء حسابات جديدة.'],
                    'users.update' => ['label' => 'تعديل الحسابات', 'hint' => 'تحديث الاسم والبريد وكلمة المرور.'],
                    'users.permissions' => ['label' => 'إدارة الصلاحيات', 'hint' => 'تغيير الدور والصلاحيات المخصصة.'],
                    'users.deactivate' => ['label' => 'تعطيل الحسابات', 'hint' => 'إيقاف الحساب أو إعادة تفعيله.'],
                ],
            ],
        ];
    }

    public static function all(): array
    {
        $permissions = [];
        foreach (self::groups() as $groupKey => $group) {
            foreach ($group['permissions'] as $key => $definition) {
                $permissions[$key] = $definition + ['group' => $groupKey, 'group_label' => $group['label']];
            }
        }

        return $permissions;
    }

    public static function keys(): array
    {
        return array_keys(self::all());
    }

    public static function defaultsForRole(string $role): array
    {
        if ($role === 'Manager') {
            return self::keys();
        }

        if ($role === 'Storekeeper') {
            return [
                'dashboard.view', 'activity.view',
                'warehouses.view', 'warehouses.create', 'warehouses.update',
                'inventories.view', 'inventories.create', 'inventories.update', 'inventory_batches.view',
                'stock_counts.view', 'stock_counts.create', 'stock_counts.update',
                'stock_transfers.view', 'stock_transfers.create', 'stock_transfers.update', 'stock_transfers.dispatch', 'stock_transfers.receive',
                'alerts.view',
                'families.view', 'families.create', 'families.update',
                'distributions.view', 'distributions.view_all', 'distributions.create', 'distributions.cancel',
                'organizations.view', 'campaigns.view',
                'donations.view', 'donations.create', 'donations.update', 'donations.receive',
                'reports.view', 'reports.export',
            ];
        }

        return [
            'dashboard.view', 'families.view', 'distributions.view', 'distributions.create',
        ];
    }

    public static function resolved(string $role, ?array $overrides = null): array
    {
        $defaults = array_fill_keys(self::defaultsForRole($role), true);
        $resolved = [];
        foreach (self::keys() as $key) {
            $resolved[$key] = array_key_exists($key, $overrides ?? [])
                ? (bool) $overrides[$key]
                : isset($defaults[$key]);
        }

        return $resolved;
    }

    public static function overridesFor(string $role, array $selectedPermissions): ?array
    {
        $selected = array_fill_keys(array_intersect(self::keys(), $selectedPermissions), true);
        $defaults = array_fill_keys(self::defaultsForRole($role), true);
        $overrides = [];

        foreach (self::keys() as $key) {
            $selectedValue = isset($selected[$key]);
            $defaultValue = isset($defaults[$key]);
            if ($selectedValue !== $defaultValue) {
                $overrides[$key] = $selectedValue;
            }
        }

        return $overrides ?: null;
    }
}
