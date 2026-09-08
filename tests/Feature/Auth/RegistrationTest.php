<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\Auth\Livewire\Auth\Register;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_component_renders(): void
    {
        Livewire::test(Register::class)
            ->assertStatus(200)
            ->assertViewIs('auth::livewire.auth.register');
    }

    public function test_register_validates_initial_fields(): void
    {
        Livewire::test(Register::class)
            ->call('register')
            ->assertHasErrors([
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => 'required',
                'phone' => 'required',
                'password' => 'required',
                'role' => 'required'
            ]);
    }
    
    // Additional tests would cover the multi-step registration flow
    // which seems complex in this application (Register/Register2)
}
