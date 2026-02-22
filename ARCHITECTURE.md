# EduSetu Platform - Technical Architecture

## System Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                        PRESENTATION LAYER                    │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐   │
│  │ Student  │  │Consultancy│  │ College  │  │  Admin   │   │
│  │   UI     │  │    UI     │  │   UI     │  │   UI     │   │
│  └────┬─────┘  └────┬──────┘  └────┬─────┘  └────┬─────┘   │
└───────┼─────────────┼──────────────┼─────────────┼─────────┘
        │             │              │             │
┌───────┼─────────────┼──────────────┼─────────────┼─────────┐
│       │      AUTHENTICATION & AUTHORIZATION LAYER │         │
│       │    ┌──────────────────────────────────┐   │         │
│       └────┤    Policies & Gates (CRITICAL)   ├───┘         │
│            │  • ApplicationPolicy             │             │
│            │  • ConsultancyPolicy             │             │
│            │  • Role-based Middleware         │             │
│            └──────────────────────────────────┘             │
└──────────────────────────────┬──────────────────────────────┘
                               │
┌──────────────────────────────┼──────────────────────────────┐
│              CONTROLLER LAYER (Route Handlers)               │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐      │
│  │StudentCtrl   │  │ConsultancyCtrl│ │CollegeCtrl   │      │
│  └──────┬───────┘  └──────┬────────┘  └──────┬───────┘      │
└─────────┼──────────────────┼──────────────────┼─────────────┘
          │                  │                  │
┌─────────┼──────────────────┼──────────────────┼─────────────┐
│         │      SERVICE LAYER (Business Logic)  │             │
│  ┌──────▼───────┐  ┌──────▼────────┐  ┌──────▼──────┐      │
│  │StudentService│  │ApplicationSvc │  │ConsultancySvc│     │
│  │              │  │  (CRITICAL)   │  │              │      │
│  │• Profile Mgmt│  │• Submit App   │  │• Student Mgmt│      │
│  │• Documents   │  │• Status Update│  │• App Submit  │      │
│  └──────┬───────┘  └──────┬────────┘  └──────┬───────┘      │
└─────────┼──────────────────┼──────────────────┼─────────────┘
          │                  │                  │
┌─────────┼──────────────────┼──────────────────┼─────────────┐
│         │         MODEL LAYER (Eloquent ORM)  │             │
│  ┌──────▼───────┐  ┌──────▼────────┐  ┌──────▼──────┐      │
│  │   Student    │  │  Application  │  │ Consultancy │      │
│  │   Model      │  │  Model        │  │   Model     │      │
│  └──────┬───────┘  └──────┬────────┘  └──────┬───────┘      │
└─────────┼──────────────────┼──────────────────┼─────────────┘
          │                  │                  │
┌─────────▼──────────────────▼──────────────────▼─────────────┐
│                     DATABASE LAYER (MySQL)                   │
│  ┌─────────────┐ ┌──────────────┐ ┌─────────────────┐       │
│  │   students  │ │ applications │ │ consultancies   │       │
│  │             │ │ (consultancy │ │                 │       │
│  │             │ │  _id REQUIRED│ │                 │       │
│  └─────────────┘ └──────────────┘ └─────────────────┘       │
│                                                               │
│  ┌─────────────┐ ┌──────────────┐ ┌─────────────────┐       │
│  │  colleges   │ │audit_logs    │ │consultancy_     │       │
│  │             │ │              │ │student_links    │       │
│  └─────────────┘ └──────────────┘ └─────────────────┘       │
└───────────────────────────────────────────────────────────────┘
```

## Critical Security Enforcement Points

### 🚨 Layer 1: Database Schema
```sql
-- applications table
consultancy_id BIGINT UNSIGNED NOT NULL  -- ← NOT NULL constraint
FOREIGN KEY (consultancy_id) REFERENCES consultancies(id)
```

### 🚨 Layer 2: Model Validation
```php
// Application.php model
protected $fillable = [
    'consultancy_id',  // REQUIRED field
    // ...
];
```

### 🚨 Layer 3: Service Layer
```php
// ApplicationService.php
public function submitApplication(array $data, int $consultancyId, int $submittedBy)
{
    // Verify consultancy-student link exists
    // Check student profile complete
    // Prevent duplicate applications
    // ALWAYS include consultancy_id
}
```

### 🚨 Layer 4: Policy Authorization
```php
// ApplicationPolicy.php
public function create(User $user): bool
{
    // ONLY consultancies with verified status
    if ($user->isConsultancy()) {
        return $user->consultancy && $user->consultancy->isVerified();
    }
    return false;  // Students BLOCKED here
}
```

### 🚨 Layer 5: Controller Validation
```php
// ConsultancyController.php
public function submitApplication(Request $request)
{
    $this->authorize('create', Application::class);  // ← Gate check
    // Only reachable by verified consultancies
}
```

### 🚨 Layer 6: Route Protection
```php
// web.php
Route::middleware(['auth', 'role:consultancy'])
    ->post('/applications/submit', [ConsultancyController::class, 'submitApplication']);
```

## Data Flow: Application Submission

```
Student Profile
      │
      ▼
Student Requests Consultancy
      │
      ▼
┌─────────────────────┐
│ Consultancy Reviews │
│  Student Request    │
└──────────┬──────────┘
           │
           ▼
    [Accepted?] ──No─→ [End]
           │
          Yes
           ▼
┌─────────────────────┐
│  Consultancy Staff  │
│  Prepares Documents │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│ 🚨 CRITICAL GATE 🚨 │
│ ConsultancyPolicy   │
│   .canSubmit()      │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│ApplicationService   │
│ .submitApplication()│
│                     │
│ Creates:            │
│  - application_id   │
│  - student_id       │
│  - consultancy_id ✓ │ ← REQUIRED
│  - college_id       │
│  - course_id        │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│   Applications      │
│      Table          │
└──────────┬──────────┘
           │
           ▼
┌─────────────────────┐
│  College Reviews    │
│  & Updates Status   │
└─────────────────────┘
```

## Database Relationships

```
Users (1) ──────── (1) Student
               │
               └─── (1) Consultancy
               │
               └─── (1) College
               │
               └─── (1) Admin

Consultancy (1) ─── (N) ConsultancyStudentLink ─── (1) Student
                        [Enforces relationship]

Application (N) ─── (1) Student
            (N) ─── (1) Consultancy  ← REQUIRED relationship
            (N) ─── (1) College
            (N) ─── (1) Course

Application (1) ─── (N) ApplicationStatusLog
            (1) ─── (N) ApplicationDocument
```

## Security Checkpoints

| Layer | Checkpoint | Action if Violated |
|-------|------------|-------------------|
| Route | `role:consultancy` middleware | 403 Forbidden |
| Gate | `create-application` gate | 403 Forbidden |
| Policy | `ApplicationPolicy::create()` | 403 Forbidden |
| Service | Link validation | Exception thrown |
| Database | NOT NULL constraint | SQL Error |

## Audit Trail

Every critical action logs to `audit_logs` table:
- Who performed the action
- What entity was affected
- Old values vs New values
- IP address & User agent
- Timestamp

## Key Technologies

- **Backend**: Laravel 10 (PHP 8.1+)
- **Database**: MySQL 8.0
- **Authentication**: Laravel Sanctum
- **Authorization**: Spatie Laravel Permission
- **Queue**: Database driver (can upgrade to Redis)
- **Storage**: Private disk for documents

## Deployment Architecture (Production)

```
┌──────────────┐
│  CloudFlare  │  ← SSL/CDN
│     SSL      │
└──────┬───────┘
       │
┌──────▼───────┐
│    Nginx     │  ← Web Server
│  (Reverse    │
│   Proxy)     │
└──────┬───────┘
       │
┌──────▼───────┐
│  PHP-FPM     │  ← Application
│  Laravel     │
└──────┬───────┘
       │
┌──────▼───────┐
│    MySQL     │  ← Database
│  (Master)    │
└──────────────┘

Separate:
- Queue Workers (Supervisor)
- Scheduler (Cron)
- Redis (Session/Cache)
```

## Performance Optimizations

1. **Database Indexing**: All foreign keys indexed
2. **Eager Loading**: Relationships loaded efficiently
3. **Query Caching**: Frequently accessed data cached
4. **Queue Jobs**: Heavy operations queued
5. **Asset Compilation**: Vite for optimized assets

---

This architecture ensures the core business rule is enforced at EVERY level, making it impossible for students to bypass the consultancy requirement.
