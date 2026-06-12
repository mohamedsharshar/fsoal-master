<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\CreditCard;
use App\Models\User;

class CreditCardPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any CreditCard');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CreditCard $creditcard): bool
    {
        return $user->checkPermissionTo('view CreditCard');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create CreditCard');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CreditCard $creditcard): bool
    {
        return $user->checkPermissionTo('update CreditCard');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CreditCard $creditcard): bool
    {
        return $user->checkPermissionTo('delete CreditCard');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any CreditCard');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, CreditCard $creditcard): bool
    {
        return $user->checkPermissionTo('restore CreditCard');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any CreditCard');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, CreditCard $creditcard): bool
    {
        return $user->checkPermissionTo('replicate CreditCard');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder CreditCard');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, CreditCard $creditcard): bool
    {
        return $user->checkPermissionTo('force-delete CreditCard');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any CreditCard');
    }
}
