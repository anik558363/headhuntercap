# cPanel Deployment Guide - Laravel Project

## 📋 Pre-deployment Checklist

1. ✅ APP_URL set correctly in `.env.production`
2. ✅ Database credentials ready
3. ✅ Domain SSL certificate installed

---

## 🚀 Method 1: Upload to public_html (Recommended)

### Step 1: Prepare Files
Upload the entire Laravel project to `public_html` folder.

### Step 2: Move Public Contents
Move all contents from `public_html/public/` to `public_html/`:
- Move `index.php`, `.htaccess`, `backEnd/`, `frontEnd/`, `uploads/` to root

### Step 3: Edit index.php
Update `public_html/index.php`:

```php
// Change these lines:
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

// To:
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
```

### Step 4: Configure .env
1. Rename `.env.production` to `.env`
2. Update with your cPanel database credentials:
   - `DB_DATABASE=cpanelusername_dbname`
   - `DB_USERNAME=cpanelusername_dbuser`
   - `DB_PASSWORD=yourpassword`
3. Set `APP_URL=https://yourdomain.com`

### Step 5: Set Permissions
In cPanel Terminal or SSH:
```bash
chmod -R 755 storage bootstrap/cache
```

### Step 6: Clear Cache
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 🚀 Method 2: Subdomain/Addon Domain (Alternative)

If your cPanel allows pointing domain to subfolder:

1. Upload Laravel to `public_html/laravel/`
2. Point domain document root to `public_html/laravel/public/`
3. Update `.env` with correct `APP_URL`

---

## ⚠️ Troubleshooting

### Assets Not Loading (CSS/JS)
1. Check `APP_URL` in `.env` - must match your domain with correct protocol (https)
2. Run: `php artisan config:clear && php artisan cache:clear`
3. Ensure `storage` folder is writable

### 500 Internal Server Error
1. Check `storage/logs/laravel.log` for errors
2. Verify PHP version (8.2+ required)
3. Check file permissions

### Mixed Content Warning
If you see mixed content (HTTP/HTTPS) warnings:
1. Make sure `APP_URL` starts with `https://`
2. The AppServiceProvider will automatically force HTTPS

### Images Not Showing
1. Check `uploads/` folder exists and has correct permissions
2. Verify image paths in database start with `uploads/` not `public/uploads/`

---

## 📁 Folder Structure After Deployment

```
public_html/
├── .htaccess (from public/)
├── index.php (modified)
├── backEnd/
├── frontEnd/
├── uploads/
├── app/
├── bootstrap/
├── config/
├── database/
├── resources/
├── routes/
├── storage/
├── vendor/
├── .env
└── ...
```

---

## 🔒 Security Recommendations

1. Set `APP_DEBUG=false` in production
2. Set `APP_ENV=production`
3. Remove `.env.example` and `.env.production` from server
4. Deny access to sensitive files via `.htaccess`
