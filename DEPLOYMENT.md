# EduSetu - Live Server Deployment Guide

## Server Details

| Item | Value |
|------|-------|
| **Domain** | https://edusetu.eastlink.xyz |
| **Server Path** | `/home/u404765524/domains/edusetu.eastlink.xyz/` |
| **Public HTML** | `/home/u404765524/domains/edusetu.eastlink.xyz/public_html` |
| **App Directory** | `/home/u404765524/domains/edusetu.eastlink.xyz/edusetu` |
| **GitHub Repo** | https://github.com/puranbthapa/edusetu |

---

## Method 1: Automated Deployment (Recommended)

### Step 1: SSH into your server

```bash
ssh u404765524@your-server-ip
```

### Step 2: Navigate to domain directory

```bash
cd /home/u404765524/domains/edusetu.eastlink.xyz/
```

### Step 3: Clone the repository

```bash
git clone https://github.com/puranbthapa/edusetu.git
```

### Step 4: Run the deploy script

```bash
chmod +x edusetu/deploy.sh
bash edusetu/deploy.sh
```

### Step 5: Configure .env file

```bash
nano /home/u404765524/domains/edusetu.eastlink.xyz/edusetu/.env
```

Update these values:

```env
APP_NAME=EduSetu
APP_ENV=production
APP_DEBUG=false
APP_URL=https://edusetu.eastlink.xyz

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

SESSION_DRIVER=file
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
```

### Step 6: Seed the database (first deployment only)

```bash
cd /home/u404765524/domains/edusetu.eastlink.xyz/edusetu
php artisan db:seed
```

---

## Method 2: Manual Deployment (Step by Step)

### Step 1: SSH into your server

```bash
ssh u404765524@your-server-ip
```

### Step 2: Clone the repo

```bash
cd /home/u404765524/domains/edusetu.eastlink.xyz/
git clone https://github.com/puranbthapa/edusetu.git
cd edusetu
```

### Step 3: Install dependencies

```bash
composer install --no-dev --optimize-autoloader
```

### Step 4: Setup environment

```bash
cp .env.example .env
nano .env
```

Edit `.env` with your production values (see Step 5 from Method 1 above).

### Step 5: Generate app key

```bash
php artisan key:generate
```

### Step 6: Copy public files to public_html

```bash
# Copy all public files
cp -rf public/. /home/u404765524/domains/edusetu.eastlink.xyz/public_html/
```

### Step 7: Update index.php paths

Edit `/home/u404765524/domains/edusetu.eastlink.xyz/public_html/index.php`:

Change all `__DIR__.'/../` references to `__DIR__.'/../edusetu/`:

```php
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$maintenancePath = __DIR__.'/../edusetu/storage/framework/maintenance.php';
if (file_exists($maintenancePath)) {
    require $maintenancePath;
}

$autoloadPath = __DIR__.'/../edusetu/vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    die('Please run "composer install" to install dependencies.');
}

require $autoloadPath;

$app = require_once __DIR__.'/../edusetu/bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
```

### Step 8: Copy .htaccess

```bash
cp public/.htaccess /home/u404765524/domains/edusetu.eastlink.xyz/public_html/.htaccess
```

### Step 9: Create storage symlink

```bash
ln -s /home/u404765524/domains/edusetu.eastlink.xyz/edusetu/storage/app/public /home/u404765524/domains/edusetu.eastlink.xyz/public_html/storage
```

### Step 10: Set permissions

```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### Step 11: Run migrations

```bash
php artisan migrate --force
```

### Step 12: Seed database

```bash
php artisan db:seed
```

### Step 13: Optimize for production

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## Updating the Live Site

After pushing changes to GitHub:

```bash
ssh u404765524@your-server-ip
cd /home/u404765524/domains/edusetu.eastlink.xyz/edusetu

git pull origin main
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Or simply run:

```bash
bash deploy.sh
```

---

## Database Setup

Before deployment, create a MySQL database through your hosting panel:

1. Go to your hosting control panel (hPanel)
2. Navigate to **Databases** → **MySQL Databases**
3. Create a new database (e.g., `u404765524_edusetu`)
4. Create a database user with a strong password 
5. Assign the user to the database with **ALL PRIVILEGES**
6. Use these credentials in your `.env` file

---

## Troubleshooting

### 500 Internal Server Error
```bash
cd /home/u404765524/domains/edusetu.eastlink.xyz/edusetu
php artisan config:clear
php artisan cache:clear
chmod -R 755 storage bootstrap/cache
```

### Check Laravel logs
```bash
cat storage/logs/laravel.log | tail -50
```

### Blank page
- Ensure `.env` has `APP_DEBUG=true` temporarily to see errors
- Check PHP version: `php -v` (needs PHP 8.1+)

### Composer memory issues on shared hosting
```bash
php -d memory_limit=-1 /usr/bin/composer install --no-dev --optimize-autoloader
```

### Clear all caches
```bash
php artisan optimize:clear
```

---

## Directory Structure on Server

```
/home/u404765524/domains/edusetu.eastlink.xyz/
├── edusetu/                    ← Laravel app (cloned from GitHub)
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── vendor/
│   ├── .env                    ← Production environment config
│   ├── artisan
│   └── composer.json
│
└── public_html/                ← Web root (served by Apache)
    ├── index.php               ← Modified to point to ../edusetu/
    ├── .htaccess               ← URL rewriting rules
    ├── robots.txt
    └── storage → (symlink)     ← Points to edusetu/storage/app/public
```
