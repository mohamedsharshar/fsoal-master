<?php

namespace Tests\Support;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

trait TestHelpers
{
    /**
     * Create a user with a specific role and all necessary permissions.
     */
    protected function createUserWithRole(string $roleName, int $roleId): User
    {
        $user = User::factory()->create(['role_id' => $roleId]);

        // Create role if it doesn't exist
        $role = Role::firstOrCreate(
            ['name' => $roleName, 'guard_name' => 'web']
        );

        $user->assignRole($role);

        return $user;
    }

    /**
     * Create a super admin user with full permissions.
     */
    protected function createSuperAdmin(): User
    {
        return $this->createUserWithRole('super_admin', User::SUPER_ADMIN);
    }

    /**
     * Create an admin user.
     */
    protected function createAdmin(): User
    {
        return $this->createUserWithRole('admin', User::ADMIN);
    }

    /**
     * Create a teacher user.
     */
    protected function createTeacher(): User
    {
        return $this->createUserWithRole('teacher', User::TEACHER);
    }

    /**
     * Create a student user.
     */
    protected function createStudent(): User
    {
        return $this->createUserWithRole('student', User::STUDENT);
    }

    /**
     * Create a parent user.
     */
    protected function createParentUser(): User
    {
        return $this->createUserWithRole('parent', User::PARENT);
    }

    /**
     * Grant specific permissions to a user.
     */
    protected function grantPermissions(User $user, array $permissions): User
    {
        foreach ($permissions as $permissionName) {
            $permission = Permission::firstOrCreate(
                ['name' => $permissionName, 'guard_name' => 'web']
            );
        }

        $user->givePermissionTo($permissions);

        return $user;
    }
}
