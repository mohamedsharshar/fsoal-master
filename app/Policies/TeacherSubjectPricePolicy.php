<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\TeacherSubjectPrice;
use App\Models\User;

class TeacherSubjectPricePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any TeacherSubjectPrice');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, TeacherSubjectPrice $teachersubjectprice): bool
    {
        return $user->checkPermissionTo('view TeacherSubjectPrice');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create TeacherSubjectPrice');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, TeacherSubjectPrice $teachersubjectprice): bool
    {
        return $user->checkPermissionTo('update TeacherSubjectPrice');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TeacherSubjectPrice $teachersubjectprice): bool
    {
        return $user->checkPermissionTo('delete TeacherSubjectPrice');
    }

    /**
     * Determine whether the user can delete any models.
     */
    public function deleteAny(User $user): bool
    {
        return $user->checkPermissionTo('delete-any TeacherSubjectPrice');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, TeacherSubjectPrice $teachersubjectprice): bool
    {
        return $user->checkPermissionTo('restore TeacherSubjectPrice');
    }

    /**
     * Determine whether the user can restore any models.
     */
    public function restoreAny(User $user): bool
    {
        return $user->checkPermissionTo('restore-any TeacherSubjectPrice');
    }

    /**
     * Determine whether the user can replicate the model.
     */
    public function replicate(User $user, TeacherSubjectPrice $teachersubjectprice): bool
    {
        return $user->checkPermissionTo('replicate TeacherSubjectPrice');
    }

    /**
     * Determine whether the user can reorder the models.
     */
    public function reorder(User $user): bool
    {
        return $user->checkPermissionTo('reorder TeacherSubjectPrice');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, TeacherSubjectPrice $teachersubjectprice): bool
    {
        return $user->checkPermissionTo('force-delete TeacherSubjectPrice');
    }

    /**
     * Determine whether the user can permanently delete any models.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->checkPermissionTo('force-delete-any TeacherSubjectPrice');
    }
}
