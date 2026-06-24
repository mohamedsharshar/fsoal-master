<?php

namespace Modules\Admin\Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\UserDetail;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        // Create users for each role
        $roles = [
            User::SUPER_ADMIN => 'SuperAdmin',
            User::ADMIN => 'Admin',
        ];

        foreach ($roles as $roleId => $roleName) {
            $user = User::firstOrCreate(
                ['email' => strtolower($roleName) . '@gmail.com'],
                [
                    'name' => $roleName . ' User',
                    'type' => $roleId === 1 ? 'super_admin' : ($roleId === 2 ? 'admin' : ($roleId === 3 ? 'teacher' : ($roleId === 4 ? 'student' : 'parent'))),
                    'password' => Hash::make('puresoft@' . date('nY') . '"'),
                    'about' => 'This is a ' . $roleName . ' user.(about)',
                    'headline' => 'Hello, I am a ' . $roleName . ' user.(headline)',
                    'gender' => 'male',
                    'intro_video' => 'm.mp4',
                    'phone' => '010' . rand(10000000, 99999999), // Random phone number
                    'role_id' => $roleId,
                ]
            );

            $details = UserDetail::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'notes' => 'This is a ' . $roleName . ' user.(notes)',
                    'bio'  => 'This is a ' . $roleName . ' user.(bio)',
                    'address' => 'This is a ' . $roleName . ' user.(address)',
                    'bank_name' => 'This is a ' . $roleName . ' user.(bank_name)',
                ]
            );
        }
    }
}
