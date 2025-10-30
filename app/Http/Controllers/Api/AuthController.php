<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Requests\Api\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AuthController extends Controller
{
    use ApiResponse;

    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Register a new user.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->register($request->validated());

            return $this->successWithData([
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
            ], 'Registration successful', 201);
        } catch (\Exception $e) {
            return $this->error('Registration failed: '.$e->getMessage(), 500);
        }
    }

    /**
     * Login a user.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->login($request->validated());

            return $this->successWithData([
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
            ], 'Login successful');
        } catch (\Exception $e) {
            return $this->error('Invalid credentials', 401);
        }
    }

    /**
     * Logout a user.
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            // Delete the current access token
            $request->user()->tokens()->where('id', $request->user()->currentAccessToken()->id)->delete();

            return $this->success('Logout successful');
        } catch (\Exception $e) {
            return $this->error('Logout failed: '.$e->getMessage(), 500);
        }
    }

    /**
     * Get authenticated user data.
     */
    public function getUser(Request $request): JsonResponse
    {
        try {
            $userId = $request->user()->id;
            $cacheKey = 'user_data_'.$userId;

            $user = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($request) {
                return $request->user();
            });

            return $this->successWithData(
                new UserResource($user),
                'User data retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->error('Failed to retrieve user data: '.$e->getMessage(), 500);
        }
    }
}
