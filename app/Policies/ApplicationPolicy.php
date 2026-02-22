<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * ApplicationPolicy
 * 
 * CRITICAL: Enforces that ONLY consultancies can create applications
 * Students are BLOCKED from creating applications directly
 */
class ApplicationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if user can view any applications
     */
    public function viewAny(User $user): bool
    {
        // Students, Consultancies, Colleges, and Admins can view applications
        return in_array($user->role, ['student', 'consultancy', 'college', 'admin']);
    }

    /**
     * Determine if user can view the application
     */
    public function view(User $user, Application $application): bool
    {
        // Student can view their own applications
        if ($user->isStudent()) {
            return $application->student->user_id === $user->id;
        }

        // Consultancy can view applications they submitted
        if ($user->isConsultancy()) {
            return $application->consultancy_id === $user->consultancy->id;
        }

        // College can view applications to their institution
        if ($user->isCollege()) {
            return $application->college_id === $user->college->id;
        }

        // Admin can view all
        return $user->isAdmin();
    }

    /**
     * 🚨 CRITICAL BUSINESS RULE 🚨
     * 
     * ONLY consultancies can create applications
     * Students are EXPLICITLY DENIED
     */
    public function create(User $user): bool
    {
        // ONLY consultancies with verified status can create applications
        if ($user->isConsultancy()) {
            return $user->consultancy && $user->consultancy->isVerified();
        }

        // Students, Colleges, and even Admins CANNOT create applications
        return false;
    }

    /**
     * Determine if user can update the application
     */
    public function update(User $user, Application $application): bool
    {
        // Consultancy can update before college reviews
        if ($user->isConsultancy()) {
            return $application->consultancy_id === $user->consultancy->id
                && $application->status === 'submitted';
        }

        // College can update status
        if ($user->isCollege()) {
            return $application->college_id === $user->college->id;
        }

        // Admin can update any
        return $user->isAdmin();
    }

    /**
     * Determine if user can delete the application
     */
    public function delete(User $user, Application $application): bool
    {
        // Only consultancy can delete their own applications (before review)
        if ($user->isConsultancy()) {
            return $application->consultancy_id === $user->consultancy->id
                && $application->status === 'submitted';
        }

        // Admin can delete any
        return $user->isAdmin();
    }

    /**
     * Determine if user can update application status
     */
    public function updateStatus(User $user, Application $application): bool
    {
        // Only college can update status
        if ($user->isCollege()) {
            return $application->college_id === $user->college->id;
        }

        // Admin can also update
        return $user->isAdmin();
    }
}
