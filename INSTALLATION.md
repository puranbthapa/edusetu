# 🚀 EduSetu - Quick Start Guide

## Installation for XAMPP (Windows)

### Step 1: Database Setup

1. Start XAMPP Control Panel
2. Start Apache and MySQL
3. Open phpMyAdmin: `http://localhost/phpmyadmin`
4. Create database:
```sql
CREATE DATABASE edusetu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 2: Configure Environment

1. Copy environment file:
```bash
copy .env.example .env
```

2. Edit `.env` file with Notepad:
```env
APP_NAME=EduSetu
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost/eud_setu/public

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=edusetu
DB_USERNAME=root
DB_PASSWORD=
```

### Step 3: Install Dependencies

Open Command Prompt in project directory:

```bash
cd C:\xampp\htdocs\eud_setu

# Install PHP dependencies
composer install

# Generate application key
php artisan key:generate

# Install Node packages (optional, for frontend assets)
npm install
npm run build
```

### Step 4: Database Migration

```bash
# Run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed
```

### Step 5: Storage Setup

```bash
# Create symbolic link for storage
php artisan storage:link
```

### Step 6: Access Application

Open browser and visit: `http://localhost/eud_setu/public`

## Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@edusetu.com | admin123 |
| **Consultancy** | consultancy@example.com | password |
| **College** | college@example.com | password |
| **Student** | student@example.com | password |

## Testing the Core Business Rule

### Test 1: Student Cannot Create Application (Expected: Blocked ❌)
1. Login as student: `student@example.com`
2. Try to access: `/consultancy/application/create`
3. **Result**: Should see 403 Forbidden error ✓

### Test 2: Consultancy Can Create Application (Expected: Allowed ✓)
1. Login as consultancy: `consultancy@example.com`
2. Go to: Students → Manage Students → Submit Application
3. **Result**: Should be able to submit application ✓

### Test 3: Unverified Consultancy Blocked (Expected: Blocked ❌)
1. Create new consultancy account
2. Try to submit application before admin verification
3. **Result**: Should be blocked until verified ✓

## Project Structure Overview

```
eud_setu/
├── app/
│   ├── Http/Controllers/     # StudentController, ConsultancyController, etc.
│   ├── Models/               # User, Student, Application, etc.
│   ├── Policies/             # Authorization rules (CRITICAL)
│   ├── Services/             # Business logic layer
│   └── Providers/            # Service providers
├── database/
│   ├── migrations/           # Database schema
│   └── seeders/              # Sample data
├── routes/
│   └── web.php              # Application routes
├── resources/
│   └── views/               # Blade templates
└── public/
    └── index.php            # Entry point
```

## Key Features to Test

### As Student:
- ✓ Create/Update profile
- ✓ Upload documents
- ✓ Request consultancy
- ✓ View application status
- ❌ Cannot create application directly

### As Consultancy:
- ✓ Accept/Reject student requests
- ✓ View assigned students
- ✓ Submit applications for students
- ✓ Track application status

### As College:
- ✓ View incoming applications
- ✓ Update application status
- ✓ Manage courses
- ✓ Issue offer letters

### As Admin:
- ✓ Verify consultancies
- ✓ Verify colleges
- ✓ Suspend accounts
- ✓ View audit logs

## Troubleshooting

### Error: "No application encryption key"
```bash
php artisan key:generate
```

### Error: "Class not found"
```bash
composer dump-autoload
```

### Error: "Access denied for user"
Check `.env` database credentials match your MySQL setup

### Error: "Storage folder not writable"
```bash
chmod -R 775 storage bootstrap/cache
# Or on Windows, right-click → Properties → Security → Edit
```

### Error: Migration fails
```bash
# Reset and re-run migrations
php artisan migrate:fresh --seed
```

## Development Server

### Using PHP Built-in Server:
```bash
php artisan serve
# Visit: http://localhost:8000
```

### Using XAMPP:
```
Visit: http://localhost/eud_setu/public
```

## Next Steps

1. **Customize Application**
   - Modify views in `resources/views/`
   - Add custom business logic in `app/Services/`
   - Update validation rules

2. **Add Features**
   - Payment gateway integration (eSewa/Khalti)
   - Email notifications
   - SMS alerts
   - Document verification system

3. **Deploy to Production**
   - Set `APP_ENV=production`
   - Set `APP_DEBUG=false`
   - Configure proper mail server
   - Setup SSL certificate
   - Configure backups

## Support

If you encounter issues:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Enable debug mode: `APP_DEBUG=true` in `.env`
3. Clear caches: `php artisan cache:clear`

## Security Reminders

⚠️ **Before going live:**
- Change all default passwords
- Update `APP_KEY` in production
- Disable debug mode
- Configure proper mail settings
- Setup regular backups
- Enable HTTPS/SSL

---

**Happy Coding! 🎓**

For detailed documentation, see [README.md](README.md)
