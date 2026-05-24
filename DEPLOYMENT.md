# نشر نظام توزيع المساعدات

## متطلبات السيرفر

- PHP 8.3+
- MySQL 8+ أو MariaDB
- Composer
- Node.js (لبناء الأصول فقط)

## خطوات النشر

```bash
git clone <repo> /var/www/aid
cd /var/www/aid
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

عدّل `.env`:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_DATABASE=aiddistribution
DB_USERNAME=...
DB_PASSWORD=...

AID_MAX_DISTRIBUTIONS_PER_FAMILY_MONTH=2
AID_EXPIRY_WARNING_DAYS=30
```

```bash
php artisan migrate --force
php artisan db:seed --force
npm install && npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## صلاحيات المجلدات (Linux)

```bash
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

## حسابات افتراضية (بعد seed)

| الدور | البريد | كلمة المرور |
|--------|--------|-------------|
| مدير | admin@aid.local | password |
| أمين مخزن | store@aid.local | password |
| موزّع | dist@aid.local | password |

**غيّر كلمات المرور فوراً في الإنتاج.**

## Laragon (تطوير محلي)

- الرابط: `http://aiddistribution.test`
- تأكد أن Document Root يشير إلى `public/`

## نسخ احتياطي

من لوحة المدير: **نسخ احتياطي** — يحمّل ملف `.sql` (MySQL) أو `.sqlite`.
