<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Authentication Controller
 * 
 * Handles all authentication operations including:
 * - User login
 * - User logout
 * - Get authenticated user info
 * - Refresh authentication token
 * 
 * @package App\Http\Controllers\Auth
 */
class AuthController extends Controller
{
    /**
     * AuthController constructor.
     * 
     * @param AuthService $service
     */
    public function __construct(private AuthService $service) {}

    /**
     * Authenticate user and generate access token
     * 
     * @param LoginRequest $request
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        return $this->service->login($request->validated());
    }

    /**
     * Logout user and revoke token
     * 
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        return $this->service->logout();
    }

    /**
     * Get currently authenticated user information
     * 
     * @return JsonResponse
     */
    public function me(): JsonResponse
    {
        return $this->service->me();
    }

    /**
     * Refresh authentication token
     * 
     * @return JsonResponse
     */
    public function refreshToken(): JsonResponse
    {
        return $this->service->refreshToken();
    }
}