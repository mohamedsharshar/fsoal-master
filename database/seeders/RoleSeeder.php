<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::create([
            'id' => 1,
            'name' => 'Super Admin',
            'guard_name' => 'web',
        ]);

        $user = User::find(1);

        $user->assignRole($role);
    }
}
