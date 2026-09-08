<?php

namespace Tests\Feature\Filament\AdminPanel;

use App\Models\Subject;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\Adminpanel\Filament\Resources\SubjectResource\Pages\CreateSubject;
use Modules\Adminpanel\Filament\Resources\SubjectResource\Pages\EditSubject;
use Modules\Adminpanel\Filament\Resources\SubjectResource\Pages\ListSubjects;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class SubjectResourceTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        // Skip these tests if the admin module is not properly loaded
        if (!class_exists(ListSubjects::class)) {
            $this->markTestSkipped('SubjectResource classes not found. Make sure modules are booted.');
        }
    }

    public function test_can_render_subject_resource_list(): void
    {
        $admin = $this->createSuperAdmin();
        $this->actingAs($admin);

        Subject::factory()->count(5)->create();

        Livewire::test(ListSubjects::class)
            ->assertSuccessful()
            ->assertCanSeeTableRecords(Subject::all());
    }

    public function test_can_render_subject_resource_create_page(): void
    {
        $admin = $this->createSuperAdmin();
        $this->actingAs($admin);

        Livewire::test(CreateSubject::class)
            ->assertSuccessful();
    }

    public function test_can_create_subject(): void
    {
        $admin = $this->createSuperAdmin();
        $this->actingAs($admin);

        Livewire::test(CreateSubject::class)
            ->fillForm([
                'name' => 'Mathematics',
                'name_en' => 'Mathematics',
                'active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('subjects', [
            'name' => 'Mathematics',
        ]);
    }

    public function test_can_render_subject_resource_edit_page(): void
    {
        $admin = $this->createSuperAdmin();
        $this->actingAs($admin);

        $subject = Subject::factory()->create();

        Livewire::test(EditSubject::class, [
            'record' => $subject->id,
        ])
            ->assertSuccessful()
            ->assertFormSet([
                'name' => $subject->name,
            ]);
    }

    public function test_can_edit_subject(): void
    {
        $admin = $this->createSuperAdmin();
        $this->actingAs($admin);

        $subject = Subject::factory()->create();

        Livewire::test(EditSubject::class, [
            'record' => $subject->id,
        ])
            ->fillForm([
                'name' => 'Advanced Math',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('subjects', [
            'id' => $subject->id,
            'name' => 'Advanced Math',
        ]);
    }

    public function test_can_delete_subject(): void
    {
        $admin = $this->createSuperAdmin();
        $this->actingAs($admin);

        $subject = Subject::factory()->create();

        Livewire::test(EditSubject::class, [
            'record' => $subject->id,
        ])
            ->callAction('delete');

        // Check soft delete if applicable, or hard delete
        $this->assertDatabaseMissing('subjects', [
            'id' => $subject->id,
            'deleted_at' => null // Meaning it's either deleted or doesn't exist
        ]);
    }
}
