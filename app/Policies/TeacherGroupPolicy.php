<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\TeacherGroup;
use App\Models\User;

class TeacherGroupPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any TeacherGroup');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TeacherGroup $teachergroup): bool
    {
        return $user->checkPermissionTo('view TeacherGroup');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create TeacherGroup');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TeacherGroup $teachergroup): bool
    {
        return $user->checkPermissionTo('update TeacherGroup');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TeacherGroup $teachergroup): bool
    {
        return $user->checkPermissionTo('delete TeacherGroup');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any TeacherGroup');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TeacherGroup $teachergroup): bool
    {
        return $user->checkPermissionTo('restore TeacherGroup');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any TeacherGroup');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, TeacherGroup $teachergroup): bool
    {
        return $user->checkPermissionTo('replicate TeacherGroup');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder TeacherGroup');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TeacherGroup $teachergroup): bool
    {
        return $user->checkPermissionTo('force-delete TeacherGroup');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any TeacherGroup');
    }
}
