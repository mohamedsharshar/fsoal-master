<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\LessonNote;
use App\Models\User;

class LessonNotePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any LessonNote');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, LessonNote $lessonnote): bool
    {
        return $user->checkPermissionTo('view LessonNote');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create LessonNote');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, LessonNote $lessonnote): bool
    {
        return $user->checkPermissionTo('update LessonNote');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, LessonNote $lessonnote): bool
    {
        return $user->checkPermissionTo('delete LessonNote');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any LessonNote');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, LessonNote $lessonnote): bool
    {
        return $user->checkPermissionTo('restore LessonNote');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any LessonNote');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, LessonNote $lessonnote): bool
    {
        return $user->checkPermissionTo('replicate LessonNote');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder LessonNote');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, LessonNote $lessonnote): bool
    {
        return $user->checkPermissionTo('force-delete LessonNote');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any LessonNote');
    }
}
