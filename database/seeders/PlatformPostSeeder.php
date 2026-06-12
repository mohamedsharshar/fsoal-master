<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PlatformPost;

class PlatformPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PlatformPost::create([
            'title' => json_encode(['ar' => 'أول منشور تجريبي', 'en' => 'First Demo Post']),
            'content' => json_encode(['ar' => 'هذا محتوى تجريبي للمنشور الأول.', 'en' => 'This is a demo content for the first post.']),
            'cover_image' => null,
            'category_id' => 1, // يفترض أن أول فئة هي Teaching Tips
            'status' => 1,
            'scheduled_at' => null,
            'published_at' => null,
            'author' => 1,
        ]);
    }
}
