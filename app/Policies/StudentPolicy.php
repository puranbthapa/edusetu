<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class StudentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if user can view any students
     */
    public function viewAny(User $user): bool
    {
        // Consultancies can view their assigned students
        // Admins can view all students
        return $user->isConsultancy() || $user->isAdmin();
    }

    /**
     * Determine if user can view the student
     */
    public function view(User $user, Student $student): bool
    {
        // Students can view their own profile
        if ($user->isStudent()) {
            return $student->user_id === $user->id;
        }

        // Consultancy can view if student is assigned to them
        if ($user->isConsultancy()) {
            return $student->consultancyLinks()
                ->where('consultancy_id', $user->consultancy->id)
                ->where('status', 'accepted')
                ->exists();
        }

        // Admin can view all
        return $user->isAdmin();
    }

    /**
     * Determine if user can update the student
     */
    public function update(User $user, Student $student): bool
    {
        // Only the student themselves can update their profile
        if ($user->isStudent()) {
            return $student->user_id === $user->id;
        }

        // Admin can update
        return $user->isAdmin();
    }

    /**
     * Determine if user can delete the student
     */
    public function delete(User $user, Student $student): bool
    {
        // Only student or admin can delete
        return ($user->isStudent() && $student->user_id === $user->id) 
            || $user->isAdmin();
    }
}
