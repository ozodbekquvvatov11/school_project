<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Http\Resources\Auth\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * Auth Service
 * 
 * Handles authentication business logic including:
 * - User login with token generation
 * - User logout with token revocation
 * - Retrieving authenticated user info
 * - Token refresh functionality
 * 
 * @package App\Services\Auth
 */
class AuthService
{
    /**
     * Authenticate user and generate access token.
     *
     * @param array $credentials
     * @return JsonResponse
     */
    public function login(array $credentials): JsonResponse
    {
        try {
            $user = User::where('email', $credentials['email'])->first();

            if (!$user || !Hash::check($credentials['password'], $user->password)) {
                return response()->json(['message' => 'Invalid credentials'], 401);
            }

            return DB::transaction(function () use ($user, $credentials) {
                /** @var User $user */
                $token = $user->createToken($credentials['device_name'] ?? 'web_portal')->plainTextToken;

                $user->update([
                    'last_login_at' => now(),
                    'remember_token' => $token,
                ]);

                return response()->json([
                    'message' => 'Login successful',
                    'token' => $token,
                    'user' => new UserResource($user),
                ], 200);
            });
        } catch (\Exception $e) {
            return response()->json(['message' => 'Server error during login'], 500);
        }
    }

    /**
     * Logout user and revoke current access token.
     *
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        $user = Auth::user();

        if ($user) {
            /** @var User $user */
            /** @var PersonalAccessToken|null $token */
            $token = $user->currentAccessToken();

            if ($token) {
                $token->delete();
            }

            $user->update(['remember_token' => null]);

            return response()->json(['message' => 'Successfully logged out']);
        }

        return response()->json(['message' => 'Unauthenticated'], 401);
    }

    /**
     * Get the currently authenticated user.
     *
     * @return JsonResponse
     */
    public function me(): JsonResponse
    {
        $user = Auth::user();

        return response()->json([
            'user' => new UserResource($user),
        ]);
    }

    /**
     * Refresh the authentication token.
     *
     * @return JsonResponse
     */
    public function refreshToken(): JsonResponse
    {
        $user = Auth::user();

        /** @var User $user */
        /** @var PersonalAccessToken|null $token */
        $token = $user->currentAccessToken();

        if ($token) {
            $token->delete();
        }

        $newToken = $user->createToken('refreshed_token')->plainTextToken;

        $user->update(['remember_token' => $newToken]);

        return response()->json([
            'token' => $newToken,
        ]);
    }
}