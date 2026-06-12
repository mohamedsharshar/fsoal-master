<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\UserCurriculumSubject;
use App\Models\User;

class UserCurriculumSubjectPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any UserCurriculumSubject');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, UserCurriculumSubject $usercurriculumsubject): bool
    {
        return $user->checkPermissionTo('view UserCurriculumSubject');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create UserCurriculumSubject');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, UserCurriculumSubject $usercurriculumsubject): bool
    {
        return $user->checkPermissionTo('update UserCurriculumSubject');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, UserCurriculumSubject $usercurriculumsubject): bool
    {
        return $user->checkPermissionTo('delete UserCurriculumSubject');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any UserCurriculumSubject');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, UserCurriculumSubject $usercurriculumsubject): bool
    {
        return $user->checkPermissionTo('restore UserCurriculumSubject');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any UserCurriculumSubject');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, UserCurriculumSubject $usercurriculumsubject): bool
    {
        return $user->checkPermissionTo('replicate UserCurriculumSubject');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder UserCurriculumSubject');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, UserCurriculumSubject $usercurriculumsubject): bool
    {
        return $user->checkPermissionTo('force-delete UserCurriculumSubject');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any UserCurriculumSubject');
    }
}
