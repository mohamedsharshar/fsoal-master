<?php

namespace Tests\Feature\Livewire\Site;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Modules\Site\Livewire\Site\Home;
use Tests\TestCase;

class HomepageComponentTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_component_renders(): void
    {
        if (!class_exists(Home::class)) {
            $this->markTestSkipped('Home component not found.');
        }

        Livewire::test(Home::class)
            ->assertStatus(200);
    }
}
