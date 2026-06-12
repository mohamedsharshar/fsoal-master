<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'نصائح التدريس',
            'name_en' => 'Teaching Tips',
            'type' => 'post',
            'status' => 1,
        ]);
        Category::create([
            'name' => 'تحديثات المنصة',
            'name_en' => 'Platform Updates',
            'type' => 'post',
            'status' => 1,
        ]);
    }
}
