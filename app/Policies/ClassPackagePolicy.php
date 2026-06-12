<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\ClassPackage;
use App\Models\User;

class ClassPackagePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any ClassPackage');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ClassPackage $classpackage): bool
    {
        return $user->checkPermissionTo('view ClassPackage');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create ClassPackage');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ClassPackage $classpackage): bool
    {
        return $user->checkPermissionTo('update ClassPackage');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ClassPackage $classpackage): bool
    {
        return $user->checkPermissionTo('delete ClassPackage');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any ClassPackage');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ClassPackage $classpackage): bool
    {
        return $user->checkPermissionTo('restore ClassPackage');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any ClassPackage');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, ClassPackage $classpackage): bool
    {
        return $user->checkPermissionTo('replicate ClassPackage');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder ClassPackage');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ClassPackage $classpackage): bool
    {
        return $user->checkPermissionTo('force-delete ClassPackage');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any ClassPackage');
    }
}
