<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use BezhanSalleh\FilamentShield\Support\Utils;
use Spatie\Permission\PermissionRegistrar;

class ShieldSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $rolesWithPermissions = '[{"name":"super_admin","guard_name":"web","permissions":["view_manager","view_any_manager","create_manager","update_manager","restore_manager","restore_any_manager","replicate_manager","reorder_manager","delete_manager","delete_any_manager","force_delete_manager","force_delete_any_manager","view_parent","view_any_parent","create_parent","update_parent","restore_parent","restore_any_parent","replicate_parent","reorder_parent","delete_parent","delete_any_parent","force_delete_parent","force_delete_any_parent","view_seniority::subject","view_any_seniority::subject","create_seniority::subject","update_seniority::subject","restore_seniority::subject","restore_any_seniority::subject","replicate_seniority::subject","reorder_seniority::subject","delete_seniority::subject","delete_any_seniority::subject","force_delete_seniority::subject","force_delete_any_seniority::subject","view_student","view_any_student","create_student","update_student","restore_student","restore_any_student","replicate_student","reorder_student","delete_student","delete_any_student","force_delete_student","force_delete_any_student","view_tutor::active","view_any_tutor::active","create_tutor::active","update_tutor::active","restore_tutor::active","restore_any_tutor::active","replicate_tutor::active","reorder_tutor::active","delete_tutor::active","delete_any_tutor::active","force_delete_tutor::active","force_delete_any_tutor::active","view_tutor::banned","view_any_tutor::banned","create_tutor::banned","update_tutor::banned","restore_tutor::banned","restore_any_tutor::banned","replicate_tutor::banned","reorder_tutor::banned","delete_tutor::banned","delete_any_tutor::banned","force_delete_tutor::banned","force_delete_any_tutor::banned","view_tutor::review","view_any_tutor::review","create_tutor::review","update_tutor::review","restore_tutor::review","restore_any_tutor::review","replicate_tutor::review","reorder_tutor::review","delete_tutor::review","delete_any_tutor::review","force_delete_tutor::review","force_delete_any_tutor::review"]}]';
        $directPermissions = '[]';

        static::makeRolesWithPermissions($rolesWithPermissions);
        static::makeDirectPermissions($directPermissions);

        $this->command->info('Shield Seeding Completed.');
    }

    protected static function makeRolesWithPermissions(string $rolesWithPermissions): void
    {
        if (! blank($rolePlusPermissions = json_decode($rolesWithPermissions, true))) {
            /** @var Model $roleModel */
            $roleModel = Utils::getRoleModel();
            /** @var Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($rolePlusPermissions as $rolePlusPermission) {
                $role = $roleModel::firstOrCreate([
                    'name' => $rolePlusPermission['name'],
                    'guard_name' => $rolePlusPermission['guard_name'],
                ]);

                if (! blank($rolePlusPermission['permissions'])) {
                    $permissionModels = collect($rolePlusPermission['permissions'])
                        ->map(fn ($permission) => $permissionModel::firstOrCreate([
                            'name' => $permission,
                            'guard_name' => $rolePlusPermission['guard_name'],
                        ]))
                        ->all();

                    $role->syncPermissions($permissionModels);
                }
            }
        }
    }

    public static function makeDirectPermissions(string $directPermissions): void
    {
        if (! blank($permissions = json_decode($directPermissions, true))) {
            /** @var Model $permissionModel */
            $permissionModel = Utils::getPermissionModel();

            foreach ($permissions as $permission) {
                if ($permissionModel::whereName($permission)->doesntExist()) {
                    $permissionModel::create([
                        'name' => $permission['name'],
                        'guard_name' => $permission['guard_name'],
                    ]);
                }
            }
        }
    }
}
