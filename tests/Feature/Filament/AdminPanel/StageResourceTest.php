<?php

namespace Tests\Feature\Filament\AdminPanel;

use App\Models\Stage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\Adminpanel\Filament\Resources\StageResource\Pages\CreateStage;
use Modules\Adminpanel\Filament\Resources\StageResource\Pages\EditStage;
use Modules\Adminpanel\Filament\Resources\StageResource\Pages\ListStages;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class StageResourceTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        if (!class_exists(ListStages::class)) {
            $this->markTestSkipped('StageResource classes not found. Make sure modules are booted.');
        }
    }

    public function test_can_render_stage_resource_list(): void
    {
        $admin = $this->createSuperAdmin();
        $this->actingAs($admin);

        Stage::factory()->count(3)->create();

        Livewire::test(ListStages::class)
            ->assertSuccessful()
            ->assertCanSeeTableRecords(Stage::all());
    }

    public function test_can_create_stage(): void
    {
        $admin = $this->createSuperAdmin();
        $this->actingAs($admin);

        Livewire::test(CreateStage::class)
            ->fillForm([
                'name' => 'High School',
                'name_en' => 'High School',
                'active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('stages', [
            'name' => 'High School',
        ]);
    }
}
