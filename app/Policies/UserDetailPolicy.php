<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\UserDetail;
use App\Models\User;

class UserDetailPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any UserDetail');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, UserDetail $userdetail): bool
    {
        return $user->checkPermissionTo('view UserDetail');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create UserDetail');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, UserDetail $userdetail): bool
    {
        return $user->checkPermissionTo('update UserDetail');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, UserDetail $userdetail): bool
    {
        return $user->checkPermissionTo('delete UserDetail');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any UserDetail');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, UserDetail $userdetail): bool
    {
        return $user->checkPermissionTo('restore UserDetail');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any UserDetail');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, UserDetail $userdetail): bool
    {
        return $user->checkPermissionTo('replicate UserDetail');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder UserDetail');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, UserDetail $userdetail): bool
    {
        return $user->checkPermissionTo('force-delete UserDetail');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any UserDetail');
    }
}
