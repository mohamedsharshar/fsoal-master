<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\ContactUs;
use App\Models\User;

class ContactUsPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any ContactUs');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ContactUs $contactus): bool
    {
        return $user->checkPermissionTo('view ContactUs');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create ContactUs');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ContactUs $contactus): bool
    {
        return $user->checkPermissionTo('update ContactUs');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ContactUs $contactus): bool
    {
        return $user->checkPermissionTo('delete ContactUs');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any ContactUs');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ContactUs $contactus): bool
    {
        return $user->checkPermissionTo('restore ContactUs');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any ContactUs');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, ContactUs $contactus): bool
    {
        return $user->checkPermissionTo('replicate ContactUs');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder ContactUs');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ContactUs $contactus): bool
    {
        return $user->checkPermissionTo('force-delete ContactUs');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any ContactUs');
    }
}
