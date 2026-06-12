<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\SenioritySubject;
use App\Models\User;

class SenioritySubjectPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any SenioritySubject');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SenioritySubject $senioritysubject): bool
    {
        return $user->checkPermissionTo('view SenioritySubject');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create SenioritySubject');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SenioritySubject $senioritysubject): bool
    {
        return $user->checkPermissionTo('update SenioritySubject');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SenioritySubject $senioritysubject): bool
    {
        return $user->checkPermissionTo('delete SenioritySubject');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any SenioritySubject');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, SenioritySubject $senioritysubject): bool
    {
        return $user->checkPermissionTo('restore SenioritySubject');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any SenioritySubject');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, SenioritySubject $senioritysubject): bool
    {
        return $user->checkPermissionTo('replicate SenioritySubject');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder SenioritySubject');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, SenioritySubject $senioritysubject): bool
    {
        return $user->checkPermissionTo('force-delete SenioritySubject');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any SenioritySubject');
    }
}
