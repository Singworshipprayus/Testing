<?php

namespace App\Http\Middleware;

use App\Services\EmailDispatcher;
use Closure;
use Illuminate\Http\Request;

class EmailDispatchMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (app()->runningInConsole()) {
            return $response;
        }

        try {
            app(EmailDispatcher::class)->dispatch();
        } catch (\Throwable $e) {
            // Intentionally swallowed
        }

        return $response;
    }
}
