<?php

namespace Tests\Feature\Middleware;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SetLocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_locale_is_set_from_session(): void
    {
        // If there's a route that tests the middleware
        $this->withSession(['locale' => 'ar'])
             ->get('/')
             ->assertStatus(200);
             
        $this->assertEquals('ar', app()->getLocale());
    }

    public function test_locale_defaults_to_config_fallback(): void
    {
        $this->get('/')
             ->assertStatus(200);
             
        $this->assertEquals(config('app.locale'), app()->getLocale());
    }
}
