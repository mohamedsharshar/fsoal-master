<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\TeacherExperience;
use App\Models\User;

class TeacherExperiencePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any TeacherExperience');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TeacherExperience $teacherexperience): bool
    {
        return $user->checkPermissionTo('view TeacherExperience');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create TeacherExperience');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TeacherExperience $teacherexperience): bool
    {
        return $user->checkPermissionTo('update TeacherExperience');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TeacherExperience $teacherexperience): bool
    {
        return $user->checkPermissionTo('delete TeacherExperience');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any TeacherExperience');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TeacherExperience $teacherexperience): bool
    {
        return $user->checkPermissionTo('restore TeacherExperience');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any TeacherExperience');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, TeacherExperience $teacherexperience): bool
    {
        return $user->checkPermissionTo('replicate TeacherExperience');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder TeacherExperience');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TeacherExperience $teacherexperience): bool
    {
        return $user->checkPermissionTo('force-delete TeacherExperience');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any TeacherExperience');
    }
}
