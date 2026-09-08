<?php

namespace Tests\Feature\Filament\AdminPanel;

use App\Models\Faq;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\Adminpanel\Filament\Resources\FaqResource\Pages\CreateFaq;
use Modules\Adminpanel\Filament\Resources\FaqResource\Pages\EditFaq;
use Modules\Adminpanel\Filament\Resources\FaqResource\Pages\ListFaqs;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class FaqResourceTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        if (!class_exists(ListFaqs::class)) {
            $this->markTestSkipped('FaqResource classes not found. Make sure modules are booted.');
        }
    }

    public function test_can_render_faq_resource_list(): void
    {
        $admin = $this->createSuperAdmin();
        $this->actingAs($admin);

        Faq::factory()->count(3)->create();

        Livewire::test(ListFaqs::class)
            ->assertSuccessful()
            ->assertCanSeeTableRecords(Faq::all());
    }

    public function test_can_create_faq(): void
    {
        $admin = $this->createSuperAdmin();
        $this->actingAs($admin);

        Livewire::test(CreateFaq::class)
            ->fillForm([
                'question' => 'What is this?',
                'question_en' => 'What is this?',
                'answer' => 'It is a platform.',
                'answer_en' => 'It is a platform.',
                'active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('faqs', [
            'question' => 'What is this?',
        ]);
    }
}
