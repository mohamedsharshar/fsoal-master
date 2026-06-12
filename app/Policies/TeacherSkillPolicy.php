<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\TeacherSkill;
use App\Models\User;

class TeacherSkillPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any TeacherSkill');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TeacherSkill $teacherskill): bool
    {
        return $user->checkPermissionTo('view TeacherSkill');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create TeacherSkill');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TeacherSkill $teacherskill): bool
    {
        return $user->checkPermissionTo('update TeacherSkill');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TeacherSkill $teacherskill): bool
    {
        return $user->checkPermissionTo('delete TeacherSkill');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any TeacherSkill');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TeacherSkill $teacherskill): bool
    {
        return $user->checkPermissionTo('restore TeacherSkill');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any TeacherSkill');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, TeacherSkill $teacherskill): bool
    {
        return $user->checkPermissionTo('replicate TeacherSkill');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder TeacherSkill');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TeacherSkill $teacherskill): bool
    {
        return $user->checkPermissionTo('force-delete TeacherSkill');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any TeacherSkill');
    }
}
