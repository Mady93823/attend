<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class StudentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any students.
     */
    public function viewAny(User $user)
    {
        return $user->hasAnyRole(['admin', 'leader']);
    }

    /**
     * Determine whether the user can view the student.
     */
    public function view(User $user, Student $student)
    {
        return $user->hasAnyRole(['admin', 'leader']);
    }

    /**
     * Determine whether the user can create students.
     */
    public function create(User $user)
    {
        return $user->hasAnyRole(['admin', 'leader']);
    }

    /**
     * Determine whether the user can update the student.
     */
    public function update(User $user, Student $student)
    {
        return $user->hasAnyRole(['admin', 'leader']);
    }

    /**
     * Determine whether the user can delete the student.
     */
    public function delete(User $user, Student $student)
    {
        return $user->hasAnyRole(['admin', 'leader']);
    }

    /**
     * Determine whether the user can restore the student.
     */
    public function restore(User $user, Student $student)
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can permanently delete the student.
     */
    public function forceDelete(User $user, Student $student)
    {
        return $user->hasRole('admin');
    }
}