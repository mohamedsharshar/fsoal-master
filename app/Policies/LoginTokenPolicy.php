<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\LoginToken;
use App\Models\User;

class LoginTokenPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any LoginToken');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, LoginToken $logintoken): bool
    {
        return $user->checkPermissionTo('view LoginToken');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create LoginToken');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, LoginToken $logintoken): bool
    {
        return $user->checkPermissionTo('update LoginToken');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, LoginToken $logintoken): bool
    {
        return $user->checkPermissionTo('delete LoginToken');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any LoginToken');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, LoginToken $logintoken): bool
    {
        return $user->checkPermissionTo('restore LoginToken');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any LoginToken');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, LoginToken $logintoken): bool
    {
        return $user->checkPermissionTo('replicate LoginToken');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder LoginToken');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, LoginToken $logintoken): bool
    {
        return $user->checkPermissionTo('force-delete LoginToken');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any LoginToken');
    }
}
