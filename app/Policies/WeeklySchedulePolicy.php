<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\WeeklySchedule;
use App\Models\User;

class WeeklySchedulePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any WeeklySchedule');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WeeklySchedule $weeklyschedule): bool
    {
        return $user->checkPermissionTo('view WeeklySchedule');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create WeeklySchedule');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WeeklySchedule $weeklyschedule): bool
    {
        return $user->checkPermissionTo('update WeeklySchedule');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WeeklySchedule $weeklyschedule): bool
    {
        return $user->checkPermissionTo('delete WeeklySchedule');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any WeeklySchedule');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WeeklySchedule $weeklyschedule): bool
    {
        return $user->checkPermissionTo('restore WeeklySchedule');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any WeeklySchedule');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, WeeklySchedule $weeklyschedule): bool
    {
        return $user->checkPermissionTo('replicate WeeklySchedule');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder WeeklySchedule');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WeeklySchedule $weeklyschedule): bool
    {
        return $user->checkPermissionTo('force-delete WeeklySchedule');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any WeeklySchedule');
    }
}
