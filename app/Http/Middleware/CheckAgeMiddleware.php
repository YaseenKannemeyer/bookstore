<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAgeMiddleware
{
    /**
     * Handle an incoming request.
     * Restricts access if the user's age (via query param) is below 18.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $age = $request->query('age');

        // If no age provided or age is under 18, redirect to homepage
        if (is_null($age) || (int) $age < 18) {
            return redirect('/')
                ->with('error', 'You must be 18 or older to access this page.');
        }

        return $next($request);
    }
}