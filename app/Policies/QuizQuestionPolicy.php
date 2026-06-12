<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\QuizQuestion;
use App\Models\User;

class QuizQuestionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any QuizQuestion');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, QuizQuestion $quizquestion): bool
    {
        return $user->checkPermissionTo('view QuizQuestion');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create QuizQuestion');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, QuizQuestion $quizquestion): bool
    {
        return $user->checkPermissionTo('update QuizQuestion');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, QuizQuestion $quizquestion): bool
    {
        return $user->checkPermissionTo('delete QuizQuestion');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any QuizQuestion');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, QuizQuestion $quizquestion): bool
    {
        return $user->checkPermissionTo('restore QuizQuestion');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any QuizQuestion');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, QuizQuestion $quizquestion): bool
    {
        return $user->checkPermissionTo('replicate QuizQuestion');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder QuizQuestion');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, QuizQuestion $quizquestion): bool
    {
        return $user->checkPermissionTo('force-delete QuizQuestion');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any QuizQuestion');
    }
}
