<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::first(); // Super admin
auth()->login($user);

$routes = Route::getRoutes();
$failed = [];

foreach ($routes as $route) {
    if (in_array('GET', $route->methods()) && !str_contains($route->uri(), '{')) {
        // Skip some routes that might logout or redirect endlessly
        if (str_contains($route->uri(), 'logout') || str_contains($route->uri(), 'login') || str_contains($route->uri(), '_ignition') || str_contains($route->uri(), 'livewire') || str_contains($route->uri(), 'sanctum')) {
            continue;
        }

        $uri = '/' . ltrim($route->uri(), '/');
        echo "Testing: $uri\n";

        try {
            $request = Request::create($uri, 'GET');
            $request->setSession($app['session']->driver());
            $app['auth']->setRequest($request);

            $response = $kernel->handle($request);
            
            if ($response->getStatusCode() >= 500) {
                echo "FAILED: $uri - Status: " . $response->getStatusCode() . "\n";
                // Get exception message if available
                if ($response->exception) {
                    echo "Exception: " . $response->exception->getMessage() . "\n";
                }
                $failed[] = [
                    'uri' => $uri,
                    'status' => $response->getStatusCode(),
                    'exception' => $response->exception ? $response->exception->getMessage() : 'Unknown'
                ];
            } else {
                echo "OK: $uri - Status: " . $response->getStatusCode() . "\n";
            }
            $kernel->terminate($request, $response);
        } catch (\Throwable $e) {
            echo "FATAL FAILED: $uri - " . $e->getMessage() . "\n";
            $failed[] = [
                'uri' => $uri,
                'status' => 'FATAL',
                'exception' => $e->getMessage()
            ];
        }
    }
}

echo "\n--- SUMMARY ---\n";
if (empty($failed)) {
    echo "All tested routes passed without 500 errors!\n";
} else {
    echo count($failed) . " routes failed:\n";
    foreach ($failed as $fail) {
        echo "- {$fail['uri']} : {$fail['exception']}\n";
    }
}
