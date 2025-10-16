<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Frameguard
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN', false);

        return $response;
    }
}
