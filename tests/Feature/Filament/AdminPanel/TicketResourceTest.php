<?php

namespace Tests\Feature\Filament\AdminPanel;

use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\Adminpanel\Filament\Resources\TicketResource\Pages\ListTickets;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class TicketResourceTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        if (!class_exists(ListTickets::class)) {
            $this->markTestSkipped('TicketResource classes not found. Make sure modules are booted.');
        }
    }

    public function test_can_render_ticket_resource_list(): void
    {
        $admin = $this->createSuperAdmin();
        $this->actingAs($admin);

        Ticket::factory()->count(3)->create();

        Livewire::test(ListTickets::class)
            ->assertSuccessful()
            ->assertCanSeeTableRecords(Ticket::all());
    }
}
