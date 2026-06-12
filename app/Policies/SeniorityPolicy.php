<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Seniority;
use App\Models\User;

class SeniorityPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any Seniority');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Seniority $seniority): bool
    {
        return $user->checkPermissionTo('view Seniority');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create Seniority');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Seniority $seniority): bool
    {
        return $user->checkPermissionTo('update Seniority');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Seniority $seniority): bool
    {
        return $user->checkPermissionTo('delete Seniority');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any Seniority');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Seniority $seniority): bool
    {
        return $user->checkPermissionTo('restore Seniority');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any Seniority');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, Seniority $seniority): bool
    {
        return $user->checkPermissionTo('replicate Seniority');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder Seniority');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Seniority $seniority): bool
    {
        return $user->checkPermissionTo('force-delete Seniority');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any Seniority');
    }
}
