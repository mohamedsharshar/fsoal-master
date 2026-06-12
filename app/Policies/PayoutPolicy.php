<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Payout;
use App\Models\User;

class PayoutPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any Payout');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Payout $payout): bool
    {
        return $user->checkPermissionTo('view Payout');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create Payout');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Payout $payout): bool
    {
        return $user->checkPermissionTo('update Payout');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Payout $payout): bool
    {
        return $user->checkPermissionTo('delete Payout');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any Payout');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Payout $payout): bool
    {
        return $user->checkPermissionTo('restore Payout');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any Payout');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, Payout $payout): bool
    {
        return $user->checkPermissionTo('replicate Payout');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder Payout');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Payout $payout): bool
    {
        return $user->checkPermissionTo('force-delete Payout');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any Payout');
    }
}
