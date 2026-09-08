<?php

namespace Tests\Feature\Filament\TeacherPanel;

use App\Models\TeacherGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\Teacher\Filament\Resources\TeacherGroupResource\Pages\CreateTeacherGroup;
use Modules\Teacher\Filament\Resources\TeacherGroupResource\Pages\EditTeacherGroup;
use Modules\Teacher\Filament\Resources\TeacherGroupResource\Pages\ListTeacherGroups;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class TeacherGroupsResourceTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        if (!class_exists(ListTeacherGroups::class)) {
            $this->markTestSkipped('TeacherGroupResource classes not found. Make sure modules are booted.');
        }
    }

    public function test_can_render_teacher_groups_resource_list(): void
    {
        $teacher = $this->createTeacher();
        $this->actingAs($teacher);

        TeacherGroup::factory()->count(3)->create(['teacher_id' => $teacher->id]);

        Livewire::test(ListTeacherGroups::class)
            ->assertSuccessful();
    }
}
