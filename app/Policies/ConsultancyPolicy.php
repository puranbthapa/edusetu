<?php

namespace App\Policies;

use App\Models\Consultancy;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ConsultancyPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if user can view any consultancies
     */
    public function viewAny(User $user): bool
    {
        // Students can view verified consultancies to request services
        // Admins can view all
        return true;
    }

    /**
     * Determine if user can view the consultancy
     */
    public function view(User $user, Consultancy $consultancy): bool
    {
        // Anyone can view verified consultancies
        if ($consultancy->isVerified()) {
            return true;
        }

        // Consultancy owner can view their own
        if ($user->isConsultancy()) {
            return $consultancy->user_id === $user->id;
        }

        // Admin can view all
        return $user->isAdmin();
    }

    /**
     * Determine if user can update the consultancy
     */
    public function update(User $user, Consultancy $consultancy): bool
    {
        // Consultancy owner can update
        if ($user->isConsultancy()) {
            return $consultancy->user_id === $user->id;
        }

        // Admin can update
        return $user->isAdmin();
    }

    /**
     * Determine if user can manage students
     */
    public function manageStudents(User $user, Consultancy $consultancy): bool
    {
        // Only verified consultancy owner or staff
        if ($user->isConsultancy()) {
            return $consultancy->user_id === $user->id 
                && $consultancy->isVerified();
        }

        return $user->isAdmin();
    }

    /**
     * Determine if user can submit applications
     */
    public function submitApplications(User $user, Consultancy $consultancy): bool
    {
        // Only verified consultancy
        if ($user->isConsultancy()) {
            return $consultancy->user_id === $user->id 
                && $consultancy->isVerified();
        }

        return false;
    }
}
