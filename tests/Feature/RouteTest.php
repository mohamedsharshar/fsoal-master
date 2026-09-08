<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;

class RouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_get_routes()
    {
        // Suppress exception handling to get actual error
        // $this->withoutExceptionHandling();
        
        $user = User::factory()->create();
        
        $routes = Route::getRoutes();
        $failed = [];
        $passed = 0;

        foreach ($routes as $route) {
            if (in_array('GET', $route->methods()) && !str_contains($route->uri(), '{')) {
                $uri = '/' . ltrim($route->uri(), '/');
                
                // Skip problematic endpoints
                if (str_contains($uri, 'logout') || str_contains($uri, 'login') || str_contains($uri, 'livewire') || str_contains($uri, 'sanctum')) {
                    continue;
                }

                $response = $this->actingAs($user)->get($uri);
                
                if ($response->getStatusCode() >= 500) {
                    $exception = $response->exception ? $response->exception->getMessage() : 'Unknown (Status ' . $response->getStatusCode() . ')';
                    $failed[] = "$uri -> $exception";
                } else {
                    $passed++;
                }
            }
        }

        if (!empty($failed)) {
            file_put_contents(base_path('failed_routes.log'), implode("\n", $failed));
            $this->fail("Failed routes:\n" . implode("\n", $failed));
        }
        
        $this->assertTrue(true);
    }
}
