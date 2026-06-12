<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\UserSubject;
use App\Models\User;

class UserSubjectPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any UserSubject');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, UserSubject $usersubject): bool
    {
        return $user->checkPermissionTo('view UserSubject');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create UserSubject');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, UserSubject $usersubject): bool
    {
        return $user->checkPermissionTo('update UserSubject');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, UserSubject $usersubject): bool
    {
        return $user->checkPermissionTo('delete UserSubject');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any UserSubject');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, UserSubject $usersubject): bool
    {
        return $user->checkPermissionTo('restore UserSubject');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any UserSubject');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, UserSubject $usersubject): bool
    {
        return $user->checkPermissionTo('replicate UserSubject');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder UserSubject');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, UserSubject $usersubject): bool
    {
        return $user->checkPermissionTo('force-delete UserSubject');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any UserSubject');
    }
}
