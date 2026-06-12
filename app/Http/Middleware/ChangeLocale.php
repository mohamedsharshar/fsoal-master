<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class ChangeLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $locale = session()->get('locale') ;

        if (($locale && !in_array($locale, ['en', 'ar']))) abort(400);
        if (!$locale) {
            session()->put('locale', config('app.locale'));
            Cookie::queue('locale', config('app.locale'), 43200);
        }

        App::setLocale($locale ?: config('app.locale'));

        return $next($request);
    }
}
