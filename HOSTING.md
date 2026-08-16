# نشر المشروع والاستضافة

## تشغيل التحسينات محلياً

```bash
php artisan migrate
```

---

## هل في استضافة مجانية لـ Laravel؟

**نعم، لكن بحدود.** مشروعك يحتاج: PHP 8.3+، MySQL، Composer، ومجلد `public` كجذر الموقع.

### خيارات مجانية (مناسبة لتجربة / جمعية صغيرة)

| المنصة | الملاحظات |
|--------|-----------|
| [InfinityFree](https://infinityfree.net) | PHP + MySQL مجاني، إعلانات، بطء أحياناً، مناسب للتجربة |
| [GoogieHost](https://googiehost.com) | مشابه — PHP استضافة مجانية |
| [Oracle Cloud Free](https://www.oracle.com/cloud/free/) | VPS مجاني (تحتاج إعداد Linux بنفسك) — **الأقوى مجاناً** لمشروع حقيقي |
| [Render](https://render.com) | باقة مجانية محدودة — Laravel يحتاج Docker أو إعداد خاص |
| [Railway](https://railway.app) | رصيد تجريبي محدود |

### غير مناسبة عادةً لـ Laravel كامل

- **Vercel / Netlify** — للمواقع الثابتة فقط (بدون PHP تقليدي)
- **GitHub Pages** — لا يشغّل Laravel

### الأفضل عملياً (حتى لو بمبلغ بسيط)

- **Hostinger / Namecheap / Contabo** — استضافة مشتركة أو VPS من ~3–5$/شهر
- استقرار أفضل، دعم PHP، نسخ احتياطي، بدون إعلانات

---

## خطوات النشر على استضافة PHP (مشتركة)

1. ارفع الملفات (أو Git deploy)
2. اجعل **Document Root** = مجلد `public` (مهم جداً)
3. أنشئ قاعدة MySQL من لوحة التحكم
4. عدّل `.env` على السيرفر:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=...
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...
```

5. على السيرفر (SSH أو Terminal الاستضافة):

```bash
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

6. صلاحيات: `storage` و `bootstrap/cache` قابلة للكتابة (775)
7. غيّر كلمات مرور المستخدمين الافتراضية فوراً

---

## Cron (اختياري)

```
* * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
```

---

## نصائح للإنتاج

- لا تترك `APP_DEBUG=true`
- نسخ احتياطي أسبوعي من قاعدة البيانات
- استخدم **CSV** للتقارير الكبيرة؛ PDF محدود بـ 500 سجل تلقائياً
- للبيانات الضخمة جداً فكّر بـ VPS (Oracle Free أو مدفوع)
