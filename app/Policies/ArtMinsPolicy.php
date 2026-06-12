<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\ArtMins;
use App\Models\User;

class ArtMinsPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any ArtMins');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ArtMins $artmins): bool
    {
        return $user->checkPermissionTo('view ArtMins');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create ArtMins');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ArtMins $artmins): bool
    {
        return $user->checkPermissionTo('update ArtMins');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ArtMins $artmins): bool
    {
        return $user->checkPermissionTo('delete ArtMins');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any ArtMins');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ArtMins $artmins): bool
    {
        return $user->checkPermissionTo('restore ArtMins');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any ArtMins');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, ArtMins $artmins): bool
    {
        return $user->checkPermissionTo('replicate ArtMins');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder ArtMins');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ArtMins $artmins): bool
    {
        return $user->checkPermissionTo('force-delete ArtMins');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any ArtMins');
    }
}
