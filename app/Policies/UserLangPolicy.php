<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\UserLang;
use App\Models\User;

class UserLangPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any UserLang');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, UserLang $userlang): bool
    {
        return $user->checkPermissionTo('view UserLang');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create UserLang');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, UserLang $userlang): bool
    {
        return $user->checkPermissionTo('update UserLang');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, UserLang $userlang): bool
    {
        return $user->checkPermissionTo('delete UserLang');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any UserLang');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, UserLang $userlang): bool
    {
        return $user->checkPermissionTo('restore UserLang');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any UserLang');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, UserLang $userlang): bool
    {
        return $user->checkPermissionTo('replicate UserLang');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder UserLang');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, UserLang $userlang): bool
    {
        return $user->checkPermissionTo('force-delete UserLang');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any UserLang');
    }
}
