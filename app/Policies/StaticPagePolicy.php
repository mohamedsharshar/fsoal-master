<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\StaticPage;
use App\Models\User;

class StaticPagePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any StaticPage');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, StaticPage $staticpage): bool
    {
        return $user->checkPermissionTo('view StaticPage');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create StaticPage');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, StaticPage $staticpage): bool
    {
        return $user->checkPermissionTo('update StaticPage');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, StaticPage $staticpage): bool
    {
        return $user->checkPermissionTo('delete StaticPage');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any StaticPage');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, StaticPage $staticpage): bool
    {
        return $user->checkPermissionTo('restore StaticPage');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any StaticPage');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, StaticPage $staticpage): bool
    {
        return $user->checkPermissionTo('replicate StaticPage');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder StaticPage');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, StaticPage $staticpage): bool
    {
        return $user->checkPermissionTo('force-delete StaticPage');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any StaticPage');
    }
}
