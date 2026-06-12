<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\UserRate;
use App\Models\User;

class UserRatePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any UserRate');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, UserRate $userrate): bool
    {
        return $user->checkPermissionTo('view UserRate');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create UserRate');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, UserRate $userrate): bool
    {
        return $user->checkPermissionTo('update UserRate');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, UserRate $userrate): bool
    {
        return $user->checkPermissionTo('delete UserRate');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any UserRate');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, UserRate $userrate): bool
    {
        return $user->checkPermissionTo('restore UserRate');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any UserRate');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, UserRate $userrate): bool
    {
        return $user->checkPermissionTo('replicate UserRate');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder UserRate');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, UserRate $userrate): bool
    {
        return $user->checkPermissionTo('force-delete UserRate');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any UserRate');
    }
}
