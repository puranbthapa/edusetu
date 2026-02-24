# EduSetu - Nepal Education Consultancy-Mediated Admission Platform

**A Laravel-based platform enforcing consultancy-mediated student applications with role-based access control.**

---

## 🎯 Core Business Rule

**Students CANNOT apply to colleges directly.**  
**All applications MUST be submitted through a verified education consultancy.**

This rule is enforced at:
- ✅ Database level (NOT NULL constraint on `consultancy_id`)
- ✅ Backend authorization (Policies/Gates)
- ✅ Service layer validation
- ✅ UI restrictions

---

## 👥 User Roles

| Role | Description |
|------|-------------|
| **Student** | Creates profile, selects consultancy, tracks applications |
| **Consultancy** | Accepts students, submits applications on their behalf |
| **College** | Reviews applications, issues offers/rejections |
| **Admin** | Verifies institutions, manages trust & disputes |

---

## 🔄 Application Workflow

1. Student registers and completes profile
2. Student selects and requests a consultancy
3. Consultancy accepts student
4. Consultancy prepares and submits application to college
5. College reviews and updates status
6. Offer letter issued to consultancy
7. Student pays fees through consultancy
8. College marks student as Registered

---

## 🚀 Installation

### Prerequisites

- PHP 8.1 or higher
- Composer
- MySQL 5.7 or higher
- Node.js & NPM (for assets)

### Setup Steps

1. **Clone/Navigate to Project**
```bash
cd c:\xampp\htdocs\eud_setu
```

2. **Install Dependencies**
```bash
composer install
npm install && npm run build
```

3. **Environment Configuration**
```bash
copy .env.example .env
```

Edit `.env` file:
```env
DB_DATABASE=edusetu
DB_USERNAME=root
DB_PASSWORD=your_password

APP_NAME=EduSetu
APP_URL=http://localhost/eud_setu
```

4. **Generate Application Key**
```bash
php artisan key:generate
```

5. **Create Database**
```sql
CREATE DATABASE edusetu CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

6. **Run Migrations**
```bash
php artisan migrate
```

7. **Seed Database**
```bash
php artisan db:seed
```

8. **Create Storage Link**
```bash
php artisan storage:link
```

9. **Start Development Server**
```bash
php artisan serve
```

Visit: `http://localhost:8000`

---

## 🔐 Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@edusetu.com | admin123 |
| Consultancy | consultancy@example.com | password |
| College | college@example.com | password |
| Student | student@example.com | password |



---

## 🏦 Commission Management

- **Admin Dashboard:** Admins can view and manage commission rates for each college.
- **Per-College Commission:** The commission rate (percentage or fixed) set by each college is visible to Admins, allowing oversight and adjustment if needed.
- **Commission Tables:** Commission structures and payments are tracked in dedicated tables (`commission_structures`, `commission_payments`).
- **Visibility:** Admins can audit commission agreements and see historical changes per college.

Database seeded successfully. Here's what was created:

Role	Count	Sample Login	Password
Admin	3	admin@edusetu.com	admin123
Consultancy	10	consultancy@example.com	password
College	10	college@example.com	password
Student	12	student@example.com	password

**⚠️ Change these passwords in production!**

---

## 📊 Database Schema

### Core Tables

**users** - All system users  
**students** - Student profiles  
**consultancies** - Consultancy profiles  
**colleges** - College/University profiles  
**courses** - Programs offered by colleges  
**applications** - Application records (requires `consultancy_id`)  
**consultancy_student_links** - Student-Consultancy relationships  
**application_status_logs** - Status change history  
**verification_requests** - Institution verification queue  
**audit_logs** - Full system audit trail  

---

## 🛡️ Security Features

### Authorization

- **Policies**: ApplicationPolicy, StudentPolicy, ConsultancyPolicy, CollegePolicy
- **Gates**: `create-application`, `verify-consultancy`, `admin-access`
- **Middleware**: `role` middleware for route protection

### Critical Gates

```php
Gate::define('create-application', function ($user) {
    // ONLY verified consultancies
    return $user->isConsultancy() && $user->consultancy->isVerified();
});
```

### File Storage

- Student documents stored in `private` storage
- Access via signed URLs only
- Size limit: 5MB per file

---

## 📁 Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── StudentController.php
│   │   ├── ConsultancyController.php
│   │   ├── CollegeController.php
│   │   └── AdminController.php
│   └── Middleware/
│       └── EnsureUserHasRole.php
├── Models/
│   ├── User.php
│   ├── Student.php
│   ├── Consultancy.php
│   ├── College.php
│   ├── Application.php (CRITICAL)
│   └── ...
├── Policies/
│   ├── ApplicationPolicy.php (CRITICAL)
│   ├── StudentPolicy.php
│   ├── ConsultancyPolicy.php
│   └── CollegePolicy.php
├── Services/
│   ├── ApplicationService.php (CRITICAL)
│   ├── ConsultancyService.php
│   ├── StudentService.php
│   └── AdminService.php
└── Providers/
    ├── AuthServiceProvider.php (CRITICAL)
    └── EventServiceProvider.php

database/
├── migrations/
│   ├── 2024_01_01_000001_create_users_table.php
│   ├── 2024_01_01_000009_create_applications_table.php (CRITICAL)
│   └── ...
└── seeders/
    └── DatabaseSeeder.php

routes/
├── web.php
└── api.php
```

---

## 🔧 Key Features

### Student Module
- Profile management
- Document uploads (passport, transcripts, etc.)
- Consultancy selection
- Application tracking (read-only)

### Consultancy Module
- Student request management
- Application submission (ONLY role with this power)
- Document uploads on behalf of students
- Application tracking

### College Module
- Application review
- Status updates
- Course management
- Offer letter issuance

### Admin Module
- Consultancy verification
- College verification
- Account suspension/activation
- Audit log viewing
- Dispute resolution

---

## 🚨 Critical Business Logic

### Application Creation Flow

```php
// ApplicationService.php
public function submitApplication(array $data, int $consultancyId, int $submittedBy)
{
    // 1. Verify consultancy-student link exists
    $link = ConsultancyStudentLink::where('student_id', $data['student_id'])
        ->where('consultancy_id', $consultancyId)
        ->where('status', 'accepted')
        ->firstOrFail();
    
    // 2. Verify student profile is complete
    // 3. Check for duplicate applications
    // 4. Create application with consultancy_id (REQUIRED)
    // 5. Log action to audit_logs
}
```

### Database Constraint

```php
// In applications migration:
$table->foreignId('consultancy_id')->constrained()->onDelete('cascade');
// This field is NOT NULLABLE
```

---

## 📝 Development Guidelines

### Adding New Features

1. **Models**: Add relationships and helper methods
2. **Services**: Implement business logic
3. **Policies**: Define authorization rules
4. **Controllers**: Handle HTTP requests
5. **Routes**: Add protected routes with middleware
6. **Migrations**: Create database schema changes

### Code Standards

- Use Service Layer for business logic
- All write operations through services
- Policies for authorization
- Audit logging for critical actions
- Validate all inputs with Form Requests

---

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter=ApplicationTest
```

---

## 📦 Deployment

### Production Checklist

- [ ] Change default passwords
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Configure mail server
- [ ] Setup queue workers
- [ ] Enable SSL/HTTPS
- [ ] Configure backups
- [ ] Setup monitoring

### Queue Workers

```bash
php artisan queue:work --queue=high,default,low
```

### Scheduled Tasks

Add to crontab:
```
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

---

## 🐛 Troubleshooting

### Common Issues

**1. Migration Errors**
```bash
php artisan migrate:fresh --seed
```

**2. Permission Issues**
```bash
chmod -R 775 storage bootstrap/cache
```

**3. Composer Issues**
```bash
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

---

## 📄 API Documentation

The platform includes REST API endpoints for mobile app integration:

- `POST /api/applications` - Submit application (Consultancy only)
- `GET /api/applications/{id}` - View application
- `PATCH /api/applications/{id}/status` - Update status (College only)

Authentication: Laravel Sanctum tokens

---

## 🤝 Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

---

## 📜 License

This project is licensed under the MIT License.

---

## 📞 Support

For technical support or questions:
- Email: support@edusetu.com
- GitHub Issues: [Create Issue](https://github.com/yourusername/edusetu/issues)

---

## 🎓 Project Philosophy

**This platform is NOT a lead-selling portal.**

It is a **controlled, transparent admission mediation system** where:
- ✅ Consultancies are accountable
- ✅ Colleges receive structured applications
- ✅ Students are protected through visibility
- ✅ Admin oversight ensures trust

The consultancy-mediated model ensures professional handling of applications and maintains quality control throughout the admission process.

---

**Built with ❤️ using Laravel 10 + MySQL**
