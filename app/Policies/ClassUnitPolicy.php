<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\ClassUnit;
use App\Models\User;

class ClassUnitPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any ClassUnit');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ClassUnit $classunit): bool
    {
        return $user->checkPermissionTo('view ClassUnit');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create ClassUnit');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ClassUnit $classunit): bool
    {
        return $user->checkPermissionTo('update ClassUnit');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ClassUnit $classunit): bool
    {
        return $user->checkPermissionTo('delete ClassUnit');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any ClassUnit');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ClassUnit $classunit): bool
    {
        return $user->checkPermissionTo('restore ClassUnit');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any ClassUnit');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, ClassUnit $classunit): bool
    {
        return $user->checkPermissionTo('replicate ClassUnit');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder ClassUnit');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ClassUnit $classunit): bool
    {
        return $user->checkPermissionTo('force-delete ClassUnit');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any ClassUnit');
    }
}
