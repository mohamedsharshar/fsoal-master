<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\UserBalance;
use App\Models\User;

class UserBalancePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any UserBalance');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, UserBalance $userbalance): bool
    {
        return $user->checkPermissionTo('view UserBalance');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create UserBalance');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, UserBalance $userbalance): bool
    {
        return $user->checkPermissionTo('update UserBalance');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, UserBalance $userbalance): bool
    {
        return $user->checkPermissionTo('delete UserBalance');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any UserBalance');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, UserBalance $userbalance): bool
    {
        return $user->checkPermissionTo('restore UserBalance');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any UserBalance');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, UserBalance $userbalance): bool
    {
        return $user->checkPermissionTo('replicate UserBalance');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder UserBalance');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, UserBalance $userbalance): bool
    {
        return $user->checkPermissionTo('force-delete UserBalance');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any UserBalance');
    }
}
