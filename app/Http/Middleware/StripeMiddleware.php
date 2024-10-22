<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class StripeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            if (!empty(request()->user()->subscription('default'))) {
                try {
                    request()->user()->subscription('default')->syncStripeStatus();
                } catch (Throwable $th) {
                }
            }
        }
        return $next($request);
    }
}
