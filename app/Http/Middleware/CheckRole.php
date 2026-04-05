<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Role Check Middleware
 * 
 * Verifies that the authenticated user has one of the allowed roles.
 * Returns 401 if not authenticated, or 403 if role is not permitted.
 * 
 * @package App\Http\Middleware
 */
class CheckRole
{
    /**
     * Handle an incoming request.
     * 
     * @param Request $request
     * @param Closure $next
     * @param mixed ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
{
    if (!Auth::check()) {
        return response()->json(['message' => 'Unauthenticated'], 401);
    }

    // Get role name based on role_id
    $roleNames = [
        1 => 'admin',
        2 => 'teacher',
        3 => 'parent',
        4 => 'student',
    ];
    
    $userRole = $roleNames[Auth::user()->role_id] ?? null;

    if (!in_array($userRole, $roles)) {
        return response()->json(['message' => 'Forbidden'], 403);
    }

    return $next($request);
}
}