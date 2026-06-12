<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\QuizAssignment;
use App\Models\User;

class QuizAssignmentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any QuizAssignment');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, QuizAssignment $quizassignment): bool
    {
        return $user->checkPermissionTo('view QuizAssignment');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create QuizAssignment');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, QuizAssignment $quizassignment): bool
    {
        return $user->checkPermissionTo('update QuizAssignment');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, QuizAssignment $quizassignment): bool
    {
        return $user->checkPermissionTo('delete QuizAssignment');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any QuizAssignment');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, QuizAssignment $quizassignment): bool
    {
        return $user->checkPermissionTo('restore QuizAssignment');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any QuizAssignment');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, QuizAssignment $quizassignment): bool
    {
        return $user->checkPermissionTo('replicate QuizAssignment');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder QuizAssignment');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, QuizAssignment $quizassignment): bool
    {
        return $user->checkPermissionTo('force-delete QuizAssignment');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any QuizAssignment');
    }
}
