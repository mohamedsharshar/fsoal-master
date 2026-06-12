<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\UserPlan;
use App\Models\User;

class UserPlanPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any UserPlan');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, UserPlan $userplan): bool
    {
        return $user->checkPermissionTo('view UserPlan');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create UserPlan');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, UserPlan $userplan): bool
    {
        return $user->checkPermissionTo('update UserPlan');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, UserPlan $userplan): bool
    {
        return $user->checkPermissionTo('delete UserPlan');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any UserPlan');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, UserPlan $userplan): bool
    {
        return $user->checkPermissionTo('restore UserPlan');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any UserPlan');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, UserPlan $userplan): bool
    {
        return $user->checkPermissionTo('replicate UserPlan');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder UserPlan');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, UserPlan $userplan): bool
    {
        return $user->checkPermissionTo('force-delete UserPlan');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any UserPlan');
    }
}
