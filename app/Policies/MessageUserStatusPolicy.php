<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\MessageUserStatus;
use App\Models\User;

class MessageUserStatusPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any MessageUserStatus');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, MessageUserStatus $messageuserstatus): bool
    {
        return $user->checkPermissionTo('view MessageUserStatus');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create MessageUserStatus');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, MessageUserStatus $messageuserstatus): bool
    {
        return $user->checkPermissionTo('update MessageUserStatus');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, MessageUserStatus $messageuserstatus): bool
    {
        return $user->checkPermissionTo('delete MessageUserStatus');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any MessageUserStatus');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, MessageUserStatus $messageuserstatus): bool
    {
        return $user->checkPermissionTo('restore MessageUserStatus');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any MessageUserStatus');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, MessageUserStatus $messageuserstatus): bool
    {
        return $user->checkPermissionTo('replicate MessageUserStatus');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder MessageUserStatus');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, MessageUserStatus $messageuserstatus): bool
    {
        return $user->checkPermissionTo('force-delete MessageUserStatus');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any MessageUserStatus');
    }
}
