<?php

namespace Tests\Feature\Filament\AdminPanel;

use App\Models\Curriculum;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\Adminpanel\Filament\Resources\CurriculumResource\Pages\CreateCurriculum;
use Modules\Adminpanel\Filament\Resources\CurriculumResource\Pages\EditCurriculum;
use Modules\Adminpanel\Filament\Resources\CurriculumResource\Pages\ListCurricula;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class CurriculumResourceTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        if (!class_exists(ListCurricula::class)) {
            $this->markTestSkipped('CurriculumResource classes not found. Make sure modules are booted.');
        }
    }

    public function test_can_render_curriculum_resource_list(): void
    {
        $admin = $this->createSuperAdmin();
        $this->actingAs($admin);

        Curriculum::factory()->count(3)->create();

        Livewire::test(ListCurricula::class)
            ->assertSuccessful()
            ->assertCanSeeTableRecords(Curriculum::all());
    }

    public function test_can_create_curriculum(): void
    {
        $admin = $this->createSuperAdmin();
        $this->actingAs($admin);

        Livewire::test(CreateCurriculum::class)
            ->fillForm([
                'name' => 'National Curriculum',
                'name_en' => 'National Curriculum',
                'active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('curricula', [
            'name' => 'National Curriculum',
        ]);
    }
}
