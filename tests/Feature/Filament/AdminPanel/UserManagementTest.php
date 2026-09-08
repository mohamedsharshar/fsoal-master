<?php

namespace Tests\Feature\Filament\AdminPanel;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\Adminpanel\Filament\Resources\RoleResource\Pages\ListRoles;
use Tests\Support\TestHelpers;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase, TestHelpers;

    protected function setUp(): void
    {
        parent::setUp();
        if (!class_exists(ListRoles::class)) {
            $this->markTestSkipped('UserManagement classes not found. Make sure modules are booted.');
        }
    }

    public function test_can_render_role_resource_list(): void
    {
        $admin = $this->createSuperAdmin();
        $this->actingAs($admin);

        Livewire::test(ListRoles::class)
            ->assertSuccessful();
    }
}
