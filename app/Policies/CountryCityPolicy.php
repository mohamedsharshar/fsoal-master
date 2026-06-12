<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\CountryCity;
use App\Models\User;

class CountryCityPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any CountryCity');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CountryCity $countrycity): bool
    {
        return $user->checkPermissionTo('view CountryCity');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create CountryCity');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CountryCity $countrycity): bool
    {
        return $user->checkPermissionTo('update CountryCity');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CountryCity $countrycity): bool
    {
        return $user->checkPermissionTo('delete CountryCity');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any CountryCity');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, CountryCity $countrycity): bool
    {
        return $user->checkPermissionTo('restore CountryCity');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any CountryCity');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, CountryCity $countrycity): bool
    {
        return $user->checkPermissionTo('replicate CountryCity');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder CountryCity');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, CountryCity $countrycity): bool
    {
        return $user->checkPermissionTo('force-delete CountryCity');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any CountryCity');
    }
}
