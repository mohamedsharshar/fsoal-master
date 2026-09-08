<?php

namespace Tests\Unit\Models;

use App\Models\TeacherGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeacherGroupTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_group_belongs_to_teacher(): void
    {
        $teacher = User::factory()->teacher()->create();
        $group = TeacherGroup::factory()->create([
            'teacher_id' => $teacher->id,
        ]);

        $this->assertNotNull($group->teacher);
        $this->assertEquals($teacher->id, $group->teacher->id);
    }

    public function test_banner_url_attribute_returns_url_when_path_exists(): void
    {
        Storage::fake('public');
        
        $path = 'banners/test.jpg';
        Storage::disk('public')->put($path, 'dummy content');
        
        $group = TeacherGroup::factory()->create([
            'banner_path' => $path,
        ]);

        $this->assertEquals(Storage::disk('public')->url($path), $group->banner_url);
    }

    public function test_banner_url_attribute_returns_null_when_path_is_null(): void
    {
        $group = TeacherGroup::factory()->create([
            'banner_path' => null,
        ]);

        $this->assertNull($group->banner_url);
    }

    public function test_teacher_group_soft_deletes(): void
    {
        $group = TeacherGroup::factory()->create();
        
        $groupId = $group->id;
        $group->delete();

        $this->assertSoftDeleted('teacher_groups', ['id' => $groupId]);
    }
}
