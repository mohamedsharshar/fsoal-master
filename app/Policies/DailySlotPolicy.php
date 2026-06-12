<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\DailySlot;
use App\Models\User;

class DailySlotPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any DailySlot');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, DailySlot $dailyslot): bool
    {
        return $user->checkPermissionTo('view DailySlot');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create DailySlot');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, DailySlot $dailyslot): bool
    {
        return $user->checkPermissionTo('update DailySlot');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, DailySlot $dailyslot): bool
    {
        return $user->checkPermissionTo('delete DailySlot');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any DailySlot');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, DailySlot $dailyslot): bool
    {
        return $user->checkPermissionTo('restore DailySlot');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any DailySlot');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, DailySlot $dailyslot): bool
    {
        return $user->checkPermissionTo('replicate DailySlot');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder DailySlot');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, DailySlot $dailyslot): bool
    {
        return $user->checkPermissionTo('force-delete DailySlot');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any DailySlot');
    }
}
