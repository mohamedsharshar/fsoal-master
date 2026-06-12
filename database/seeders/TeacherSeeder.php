<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = [
            ['name' => 'أحمد محمد', 'name_en' => 'Ahmed Mohamed', 'email' => 'ahmed@example.com', 'gender' => 'male'],
            ['name' => 'منى علي', 'name_en' => 'Mona Ali', 'email' => 'mona@example.com', 'gender' => 'female'],
            ['name' => 'خالد حسن', 'name_en' => 'Khaled Hassan', 'email' => 'khaled@example.com', 'gender' => 'male'],
            ['name' => 'سارة محمود', 'name_en' => 'Sara Mahmoud', 'email' => 'sara@example.com', 'gender' => 'female'],
            ['name' => 'محمود عادل', 'name_en' => 'Mahmoud Adel', 'email' => 'mahmoud@example.com', 'gender' => 'male'],
            ['name' => 'نورهان السيد', 'name_en' => 'Norhan Elsayed', 'email' => 'norhan@example.com', 'gender' => 'female'],
            ['name' => 'إبراهيم علي', 'name_en' => 'Ibrahim Ali', 'email' => 'ibrahim@example.com', 'gender' => 'male'],
            ['name' => 'رحاب سامي', 'name_en' => 'Rehab Sami', 'email' => 'rehab@example.com', 'gender' => 'female'],
            ['name' => 'يوسف طارق', 'name_en' => 'Youssef Tarek', 'email' => 'youssef@example.com', 'gender' => 'male'],
            ['name' => 'دينا خالد', 'name_en' => 'Dina Khaled', 'email' => 'dina@example.com', 'gender' => 'female'],
        ];

        foreach ($teachers as $teacher) {
            DB::table('users')->insert([
                'name' => $teacher['name'],
                'name_en' => $teacher['name_en'],
                'email' => $teacher['email'],
                'password' => Hash::make('12345678'),
                'role_id' => 3,
                'gender' => $teacher['gender'],
                'status' => 'active',
                'is_active' => 'Y',
                'type' => 'teacher',
                'parent_id' => 0,
                'register_steps' => 8,
                'about' => json_encode(['ar' => 'نبذة عن المدرس', 'en' => 'About the teacher']),
                //'headline' => json_encode(['ar' => 'مدرس مادة', 'en' => 'Subject Teacher']),
                'feedback' => json_encode([]),
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}









