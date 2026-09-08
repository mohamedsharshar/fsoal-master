<?php

namespace Tests\Feature\Filament\AdminPanel;

use App\Models\ContactUs;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\Adminpanel\Filament\Resources\ContactUsResource\Pages\ListContactUs;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class ContactUsResourceTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        if (!class_exists(ListContactUs::class)) {
            $this->markTestSkipped('ContactUsResource classes not found. Make sure modules are booted.');
        }
    }

    public function test_can_render_contact_us_resource_list(): void
    {
        $admin = $this->createSuperAdmin();
        $this->actingAs($admin);

        ContactUs::factory()->count(3)->create();

        Livewire::test(ListContactUs::class)
            ->assertSuccessful()
            ->assertCanSeeTableRecords(ContactUs::all());
    }
}
