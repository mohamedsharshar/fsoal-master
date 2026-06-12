<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DefaultUsersSeeder extends Seeder
{
    public function run(): void
    {
        $defaultUsers = [
            [
                'email' => 'superadmin@gmail.com',
                'name' => 'Super Admin',
                'type' => 'super_admin',
                'role_id' => 1,
            ],
            [
                'email' => 'admin@gmail.com',
                'name' => 'System Admin',
                'type' => 'admin',
                'role_id' => 2,
            ],
            [
                'email' => 'teacher@gmail.com',
                'name' => 'Demo Teacher',
                'type' => 'teacher',
                'role_id' => 3,
            ],
            [
                'email' => 'student@gmail.com',
                'name' => 'Demo Student',
                'type' => 'student',
                'role_id' => 4,
            ],
            [
                'email' => 'parent@gmail.com',
                'name' => 'Demo Parent',
                'type' => 'parent',
                'role_id' => 5,
            ]
        ];

        foreach ($defaultUsers as $userData) {
            $user = User::firstOrNew(['email' => $userData['email']]);
            $user->name = $userData['name'];
            $user->type = $userData['type'];
            $user->role_id = $userData['role_id'];
            $user->password = Hash::make('password123');
            $user->status = 'active';
            $user->is_active = 'Y';
            $user->email_verified_at = now();
            $user->save();
        }
    }
}
