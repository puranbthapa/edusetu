<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\Student;
use App\Models\Consultancy;
use App\Models\College;
use App\Policies\ApplicationPolicy;
use App\Policies\StudentPolicy;
use App\Policies\ConsultancyPolicy;
use App\Policies\CollegePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Application::class => ApplicationPolicy::class,
        Student::class => StudentPolicy::class,
        Consultancy::class => ConsultancyPolicy::class,
        College::class => CollegePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Gate for admin-only actions
        Gate::define('admin-access', function ($user) {
            return $user->isAdmin();
        });

        // Gate to verify consultancies
        Gate::define('verify-consultancy', function ($user) {
            return $user->isAdmin();
        });

        // Gate to verify colleges
        Gate::define('verify-college', function ($user) {
            return $user->isAdmin();
        });

        // Gate to suspend accounts
        Gate::define('suspend-account', function ($user) {
            return $user->isAdmin();
        });

        // Gate to view audit logs
        Gate::define('view-audit-logs', function ($user) {
            return $user->isAdmin();
        });

        /**
         * 🚨 CRITICAL GATE 🚨
         * 
         * Explicitly block students from creating applications
         * This is the CORE BUSINESS RULE of the platform
         */
        Gate::define('create-application', function ($user) {
            // ONLY verified consultancies can create applications
            if ($user->isConsultancy() && $user->consultancy) {
                return $user->consultancy->isVerified();
            }

            // Students are EXPLICITLY BLOCKED
            // Colleges and Admins are also blocked
            return false;
        });

        // Gate for students to request consultancy
        Gate::define('request-consultancy', function ($user) {
            return $user->isStudent();
        });

        // Gate for consultancy to manage students
        Gate::define('manage-students', function ($user) {
            return $user->isConsultancy() 
                && $user->consultancy 
                && $user->consultancy->isVerified();
        });
    }
}
