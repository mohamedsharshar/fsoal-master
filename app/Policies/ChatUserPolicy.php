<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\ChatUser;
use App\Models\User;

class ChatUserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any ChatUser');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ChatUser $chatuser): bool
    {
        return $user->checkPermissionTo('view ChatUser');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create ChatUser');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ChatUser $chatuser): bool
    {
        return $user->checkPermissionTo('update ChatUser');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ChatUser $chatuser): bool
    {
        return $user->checkPermissionTo('delete ChatUser');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any ChatUser');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ChatUser $chatuser): bool
    {
        return $user->checkPermissionTo('restore ChatUser');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any ChatUser');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, ChatUser $chatuser): bool
    {
        return $user->checkPermissionTo('replicate ChatUser');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder ChatUser');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ChatUser $chatuser): bool
    {
        return $user->checkPermissionTo('force-delete ChatUser');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any ChatUser');
    }
}
