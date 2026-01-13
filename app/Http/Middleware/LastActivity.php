<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LastActivity
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && (! auth()->user()->last_activity || auth()->user()->last_activity->diffInMinutes(now()) >= 5)) {
            auth()->user()->disableLogging()->update(['last_activity' => now()]);
        }

        return $next($request);
    }
}
