<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\NotificationUsersStatuses;
use App\Models\User;

class NotificationUsersStatusesPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any NotificationUsersStatuses');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, NotificationUsersStatuses $notificationusersstatuses): bool
    {
        return $user->checkPermissionTo('view NotificationUsersStatuses');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create NotificationUsersStatuses');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, NotificationUsersStatuses $notificationusersstatuses): bool
    {
        return $user->checkPermissionTo('update NotificationUsersStatuses');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, NotificationUsersStatuses $notificationusersstatuses): bool
    {
        return $user->checkPermissionTo('delete NotificationUsersStatuses');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any NotificationUsersStatuses');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, NotificationUsersStatuses $notificationusersstatuses): bool
    {
        return $user->checkPermissionTo('restore NotificationUsersStatuses');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any NotificationUsersStatuses');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, NotificationUsersStatuses $notificationusersstatuses): bool
    {
        return $user->checkPermissionTo('replicate NotificationUsersStatuses');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder NotificationUsersStatuses');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, NotificationUsersStatuses $notificationusersstatuses): bool
    {
        return $user->checkPermissionTo('force-delete NotificationUsersStatuses');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any NotificationUsersStatuses');
    }
}
