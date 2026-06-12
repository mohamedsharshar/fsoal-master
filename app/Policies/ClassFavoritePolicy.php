<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\ClassFavorite;
use App\Models\User;

class ClassFavoritePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any ClassFavorite');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ClassFavorite $classfavorite): bool
    {
        return $user->checkPermissionTo('view ClassFavorite');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create ClassFavorite');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ClassFavorite $classfavorite): bool
    {
        return $user->checkPermissionTo('update ClassFavorite');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ClassFavorite $classfavorite): bool
    {
        return $user->checkPermissionTo('delete ClassFavorite');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any ClassFavorite');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ClassFavorite $classfavorite): bool
    {
        return $user->checkPermissionTo('restore ClassFavorite');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any ClassFavorite');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, ClassFavorite $classfavorite): bool
    {
        return $user->checkPermissionTo('replicate ClassFavorite');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder ClassFavorite');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ClassFavorite $classfavorite): bool
    {
        return $user->checkPermissionTo('force-delete ClassFavorite');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any ClassFavorite');
    }
}
