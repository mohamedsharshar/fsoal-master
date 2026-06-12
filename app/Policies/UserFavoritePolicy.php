<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\UserFavorite;
use App\Models\User;

class UserFavoritePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any UserFavorite');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, UserFavorite $userfavorite): bool
    {
        return $user->checkPermissionTo('view UserFavorite');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create UserFavorite');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, UserFavorite $userfavorite): bool
    {
        return $user->checkPermissionTo('update UserFavorite');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, UserFavorite $userfavorite): bool
    {
        return $user->checkPermissionTo('delete UserFavorite');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any UserFavorite');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, UserFavorite $userfavorite): bool
    {
        return $user->checkPermissionTo('restore UserFavorite');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any UserFavorite');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, UserFavorite $userfavorite): bool
    {
        return $user->checkPermissionTo('replicate UserFavorite');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder UserFavorite');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, UserFavorite $userfavorite): bool
    {
        return $user->checkPermissionTo('force-delete UserFavorite');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any UserFavorite');
    }
}
