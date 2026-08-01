<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\AuthResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService)
    {
    }

    public function register(RegisterRequest $request): AuthResource
    {
        ['user' => $user, 'token' => $token] = $this->authService->register($request->validated());

        return new AuthResource($user, $token);
    }

    public function login(LoginRequest $request): AuthResource
    {
        ['user' => $user, 'token' => $token] = $this->authService->login($request->validated());

        return new AuthResource($user, $token);
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request->user());

        return response()->json([
            'message' => 'Successfully logged out.',
        ], 200);
    }
}
