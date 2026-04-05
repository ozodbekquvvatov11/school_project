<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * User Active Check Middleware
 * 
 * Ensures the authenticated user has an active account.
 * Logs out inactive users and returns a 403 response.
 * 
 * @package App\Http\Middleware
 */
class EnsureUserIsActive
{
    /**
     * Handle an incoming request.
     * 
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return response()->json([
                'message' => 'Unauthenticated'
            ], 401);
        }

        if (Auth::user()->is_active === false) {
            Auth::logout();

            return response()->json([
                'message' => 'Your account is inactive'
            ], 403);
        }

        return $next($request);
    }
}