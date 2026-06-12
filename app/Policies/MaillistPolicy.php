<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Maillist;
use App\Models\User;

class MaillistPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any Maillist');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Maillist $maillist): bool
    {
        return $user->checkPermissionTo('view Maillist');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create Maillist');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Maillist $maillist): bool
    {
        return $user->checkPermissionTo('update Maillist');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Maillist $maillist): bool
    {
        return $user->checkPermissionTo('delete Maillist');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any Maillist');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Maillist $maillist): bool
    {
        return $user->checkPermissionTo('restore Maillist');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any Maillist');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, Maillist $maillist): bool
    {
        return $user->checkPermissionTo('replicate Maillist');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder Maillist');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Maillist $maillist): bool
    {
        return $user->checkPermissionTo('force-delete Maillist');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any Maillist');
    }
}
