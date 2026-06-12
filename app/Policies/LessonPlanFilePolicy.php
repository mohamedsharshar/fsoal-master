<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\LessonPlanFile;
use App\Models\User;

class LessonPlanFilePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any LessonPlanFile');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, LessonPlanFile $lessonplanfile): bool
    {
        return $user->checkPermissionTo('view LessonPlanFile');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create LessonPlanFile');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, LessonPlanFile $lessonplanfile): bool
    {
        return $user->checkPermissionTo('update LessonPlanFile');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, LessonPlanFile $lessonplanfile): bool
    {
        return $user->checkPermissionTo('delete LessonPlanFile');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any LessonPlanFile');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, LessonPlanFile $lessonplanfile): bool
    {
        return $user->checkPermissionTo('restore LessonPlanFile');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any LessonPlanFile');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, LessonPlanFile $lessonplanfile): bool
    {
        return $user->checkPermissionTo('replicate LessonPlanFile');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder LessonPlanFile');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, LessonPlanFile $lessonplanfile): bool
    {
        return $user->checkPermissionTo('force-delete LessonPlanFile');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any LessonPlanFile');
    }
}
