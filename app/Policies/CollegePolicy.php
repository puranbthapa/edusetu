<?php

namespace App\Policies;

use App\Models\College;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CollegePolicy
{
    use HandlesAuthorization;

    /**
     * Determine if user can view any colleges
     */
    public function viewAny(User $user): bool
    {
        // Everyone can view verified colleges
        return true;
    }

    /**
     * Determine if user can view the college
     */
    public function view(User $user, College $college): bool
    {
        // Anyone can view verified colleges
        if ($college->isVerified()) {
            return true;
        }

        // College owner can view their own
        if ($user->isCollege()) {
            return $college->user_id === $user->id;
        }

        // Admin can view all
        return $user->isAdmin();
    }

    /**
     * Determine if user can update the college
     */
    public function update(User $user, College $college): bool
    {
        // College owner can update
        if ($user->isCollege()) {
            return $college->user_id === $user->id;
        }

        // Admin can update
        return $user->isAdmin();
    }

    /**
     * Determine if user can manage courses
     */
    public function manageCourses(User $user, College $college): bool
    {
        // Only college owner
        if ($user->isCollege()) {
            return $college->user_id === $user->id;
        }

        return $user->isAdmin();
    }

    /**
     * Determine if user can review applications
     */
    public function reviewApplications(User $user, College $college): bool
    {
        // Only verified college
        if ($user->isCollege()) {
            return $college->user_id === $user->id 
                && $college->isVerified();
        }

        return $user->isAdmin();
    }
}
