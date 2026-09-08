<?php

namespace Tests\Feature\Filament\AdminPanel;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class AdminPanelAccessTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    public function test_admin_panel_dashboard_renders_for_super_admin(): void
    {
        $admin = $this->createSuperAdmin();

        $response = $this->actingAs($admin)->get('/adminpanel');

        $response->assertStatus(200);
        // Dashboard uses Filament component
        $response->assertSeeLivewire('filament.adminpanel.pages.dashboard');
    }

    public function test_admin_panel_dashboard_renders_for_admin(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/adminpanel');

        $response->assertStatus(200);
        $response->assertSeeLivewire('filament.adminpanel.pages.dashboard');
    }
}
