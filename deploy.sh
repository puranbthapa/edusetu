#!/bin/bash
# ============================================
# EduSetu Deployment Script
# Server: edusetu.eastlink.xyz
# Hosting: Shared Hosting (Hostinger)
# ============================================

set -e

# Configuration
APP_DIR="/home/u404765524/domains/edusetu.eastlink.xyz/edusetu"
PUBLIC_HTML="/home/u404765524/domains/edusetu.eastlink.xyz/public_html"
REPO_URL="https://github.com/puranbthapa/edusetu.git"
BRANCH="main"

echo "=========================================="
echo "  EduSetu Deployment Script"
echo "=========================================="

# Step 1: Clone or pull latest code
if [ -d "$APP_DIR" ]; then
    echo "[1/8] Pulling latest code..."
    cd "$APP_DIR"
    git pull origin $BRANCH
else
    echo "[1/8] Cloning repository..."
    git clone -b $BRANCH $REPO_URL "$APP_DIR"
    cd "$APP_DIR"
fi

# Step 2: Install PHP dependencies (no dev)
echo "[2/8] Installing Composer dependencies..."
cd "$APP_DIR"
composer install --no-dev --optimize-autoloader --no-interaction

# Step 3: Setup .env if not exists
if [ ! -f "$APP_DIR/.env" ]; then
    echo "[3/8] Creating .env file..."
    cp "$APP_DIR/.env.example" "$APP_DIR/.env"
    echo ""
    echo "⚠️  IMPORTANT: Edit $APP_DIR/.env with your production settings!"
    echo "    - APP_ENV=production"
    echo "    - APP_DEBUG=false"
    echo "    - APP_URL=https://edusetu.eastlink.xyz"
    echo "    - Database credentials"
    echo ""
else
    echo "[3/8] .env file already exists, skipping..."
fi

# Step 4: Generate app key if not set
if grep -q "APP_KEY=$" "$APP_DIR/.env" 2>/dev/null || grep -q "APP_KEY=base64" "$APP_DIR/.env" 2>/dev/null; then
    echo "[4/8] App key already set, skipping..."
else
    echo "[4/8] Generating application key..."
    php artisan key:generate --force
fi

# Step 5: Setup public_html symlink
echo "[5/8] Setting up public_html..."

# Backup existing public_html content if it's not a symlink
if [ -d "$PUBLIC_HTML" ] && [ ! -L "$PUBLIC_HTML" ]; then
    # Remove default files but keep any custom ones
    echo "  Preparing public_html directory..."

    # Copy Laravel public files to public_html
    cp -rf "$APP_DIR/public/." "$PUBLIC_HTML/"

    # Create modified index.php that points to the app directory
    cat > "$PUBLIC_HTML/index.php" << 'PHPEOF'
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
*/

$maintenancePath = __DIR__.'/../edusetu/storage/framework/maintenance.php';
if (file_exists($maintenancePath)) {
    require $maintenancePath;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
*/

$autoloadPath = __DIR__.'/../edusetu/vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    die('Please run "composer install" to install dependencies.');
}

require $autoloadPath;

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
*/

$app = require_once __DIR__.'/../edusetu/bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
PHPEOF

    # Copy .htaccess
    cp -f "$APP_DIR/public/.htaccess" "$PUBLIC_HTML/.htaccess"
fi

# Step 6: Set proper permissions
echo "[6/8] Setting permissions..."
chmod -R 755 "$APP_DIR/storage"
chmod -R 755 "$APP_DIR/bootstrap/cache"

# Step 7: Run migrations
echo "[7/8] Running migrations..."
cd "$APP_DIR"
php artisan migrate --force

# Step 8: Optimize for production
echo "[8/8] Optimizing for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Create storage link (pointing from public_html to storage)
if [ ! -L "$PUBLIC_HTML/storage" ]; then
    ln -s "$APP_DIR/storage/app/public" "$PUBLIC_HTML/storage"
    echo "  Storage symlink created."
fi

echo ""
echo "=========================================="
echo "  ✅ Deployment Complete!"
echo "=========================================="
echo ""
echo "  URL: https://edusetu.eastlink.xyz"
echo "  App: $APP_DIR"
echo "  Web: $PUBLIC_HTML"
echo ""
echo "  Don't forget to:"
echo "  1. Edit .env with production database credentials"
echo "  2. Run: php artisan db:seed (if first deployment)"
echo "  3. Set APP_DEBUG=false in .env"
echo ""
