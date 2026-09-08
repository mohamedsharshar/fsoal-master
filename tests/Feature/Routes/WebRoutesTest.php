<?php

namespace Tests\Feature\Routes;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_returns_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_about_page_returns_successful_response(): void
    {
        // Replace with actual route if different
        $response = $this->get('/about_us');

        $response->assertStatus(200);
    }

    public function test_contact_page_returns_successful_response(): void
    {
        // Replace with actual route if different
        $response = $this->get('/contact_us');

        $response->assertStatus(200);
    }

    public function test_login_page_returns_successful_response(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(302);
    }

    public function test_register_page_returns_successful_response(): void
    {
        $response = $this->get('/teacher/signup');

        $response->assertStatus(200);
    }
}
