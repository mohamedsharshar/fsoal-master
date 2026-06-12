<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Referrals;
use App\Models\User;

class ReferralsPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any Referrals');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Referrals $referrals): bool
    {
        return $user->checkPermissionTo('view Referrals');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create Referrals');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Referrals $referrals): bool
    {
        return $user->checkPermissionTo('update Referrals');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Referrals $referrals): bool
    {
        return $user->checkPermissionTo('delete Referrals');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any Referrals');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Referrals $referrals): bool
    {
        return $user->checkPermissionTo('restore Referrals');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any Referrals');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, Referrals $referrals): bool
    {
        return $user->checkPermissionTo('replicate Referrals');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder Referrals');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Referrals $referrals): bool
    {
        return $user->checkPermissionTo('force-delete Referrals');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any Referrals');
    }
}
