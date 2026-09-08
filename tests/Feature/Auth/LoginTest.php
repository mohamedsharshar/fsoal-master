<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\Auth\Livewire\Auth\Login;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_component_renders(): void
    {
        Livewire::test(Login::class)
            ->assertStatus(200)
            ->assertViewIs('auth::livewire.auth.login');
    }

    public function test_user_can_login_with_email(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        Livewire::test(Login::class)
            ->set('email_phone', 'test@example.com')
            ->set('password', 'password123')
            ->call('login')
            ->assertRedirect('dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_login_with_phone(): void
    {
        $user = User::factory()->create([
            'phone' => '0512345678',
            'password' => bcrypt('password123'),
        ]);

        Livewire::test(Login::class)
            ->set('email_phone', '0512345678')
            ->set('password', 'password123')
            ->call('login')
            ->assertRedirect('dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        Livewire::test(Login::class)
            ->set('email_phone', 'test@example.com')
            ->set('password', 'wrongpassword')
            ->call('login')
            ->assertHasErrors(['email_phone']);

        $this->assertGuest();
    }

    public function test_login_validates_required_fields(): void
    {
        Livewire::test(Login::class)
            ->call('login')
            ->assertHasErrors(['email_phone', 'password']);
    }
}
