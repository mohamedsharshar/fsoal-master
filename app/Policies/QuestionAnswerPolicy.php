<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\QuestionAnswer;
use App\Models\User;

class QuestionAnswerPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any QuestionAnswer');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, QuestionAnswer $questionanswer): bool
    {
        return $user->checkPermissionTo('view QuestionAnswer');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create QuestionAnswer');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, QuestionAnswer $questionanswer): bool
    {
        return $user->checkPermissionTo('update QuestionAnswer');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, QuestionAnswer $questionanswer): bool
    {
        return $user->checkPermissionTo('delete QuestionAnswer');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any QuestionAnswer');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, QuestionAnswer $questionanswer): bool
    {
        return $user->checkPermissionTo('restore QuestionAnswer');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any QuestionAnswer');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, QuestionAnswer $questionanswer): bool
    {
        return $user->checkPermissionTo('replicate QuestionAnswer');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder QuestionAnswer');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, QuestionAnswer $questionanswer): bool
    {
        return $user->checkPermissionTo('force-delete QuestionAnswer');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any QuestionAnswer');
    }
}
