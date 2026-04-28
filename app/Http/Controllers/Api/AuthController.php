<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    use ApiResponse;

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = User::create($validated);
        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse(
            message: 'User registered successfully.',
            data: [
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer',
            ],
            status: 201
        );
    }

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! auth()->attempt($credentials)) {
            return $this->errorResponse(
                message: 'Invalid credentials.',
                errors: [
                    'email' => ['The provided credentials are incorrect.'],
                ],
                status: 401
            );
        }

        /** @var \App\Models\User $user */
        $user = $request->user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse(
            message: 'Login successful.',
            data: [
                'user' => $user,
                'token' => $token,
                'token_type' => 'Bearer',
            ]
        );
    }

    public function logout(): JsonResponse
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();
        $user->currentAccessToken()?->delete();

        return $this->successResponse(
            message: 'Logout successful.',
            data: []
        );
    }
}
