<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\ClassPackageUnit;
use App\Models\User;

class ClassPackageUnitPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any ClassPackageUnit');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ClassPackageUnit $classpackageunit): bool
    {
        return $user->checkPermissionTo('view ClassPackageUnit');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create ClassPackageUnit');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ClassPackageUnit $classpackageunit): bool
    {
        return $user->checkPermissionTo('update ClassPackageUnit');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ClassPackageUnit $classpackageunit): bool
    {
        return $user->checkPermissionTo('delete ClassPackageUnit');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any ClassPackageUnit');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ClassPackageUnit $classpackageunit): bool
    {
        return $user->checkPermissionTo('restore ClassPackageUnit');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any ClassPackageUnit');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, ClassPackageUnit $classpackageunit): bool
    {
        return $user->checkPermissionTo('replicate ClassPackageUnit');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder ClassPackageUnit');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ClassPackageUnit $classpackageunit): bool
    {
        return $user->checkPermissionTo('force-delete ClassPackageUnit');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any ClassPackageUnit');
    }
}
