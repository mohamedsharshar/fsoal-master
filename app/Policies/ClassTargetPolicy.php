<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\ClassTarget;
use App\Models\User;

class ClassTargetPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any ClassTarget');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ClassTarget $classtarget): bool
    {
        return $user->checkPermissionTo('view ClassTarget');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create ClassTarget');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ClassTarget $classtarget): bool
    {
        return $user->checkPermissionTo('update ClassTarget');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ClassTarget $classtarget): bool
    {
        return $user->checkPermissionTo('delete ClassTarget');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any ClassTarget');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ClassTarget $classtarget): bool
    {
        return $user->checkPermissionTo('restore ClassTarget');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any ClassTarget');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, ClassTarget $classtarget): bool
    {
        return $user->checkPermissionTo('replicate ClassTarget');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder ClassTarget');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ClassTarget $classtarget): bool
    {
        return $user->checkPermissionTo('force-delete ClassTarget');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any ClassTarget');
    }
}
