<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\AuthRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthService
{
    protected AuthRepository $authRepository;

    public function __construct(AuthRepository $authRepository)
    {
        $this->authRepository = $authRepository;
    }

    /**
     * Register a new user
     */
    public function register(array $data): array
    {
        // Hash the password
        $data['password'] = Hash::make($data['password']);

        // Create the user
        $user = $this->authRepository->createUser($data);

        // Generate token
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ];
    }

    /**
     * Login user
     */
    public function login(array $credentials): array
    {
        // Find user by email
        $user = $this->authRepository->findByEmail($credentials['email']);

        // Check if user exists and password is correct
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Generate token
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ];
    }

    /**
     * Logout user
     */
    public function logout(User $user): bool
    {
        // Revoke all tokens
        return $user->tokens()->delete();
    }

    /**
     * Get authenticated user
     */
    public function me(): User
    {
        return Auth::user();
    }

    /**
     * Refresh token
     */
    public function refresh(User $user): array
    {
        // Revoke current token
        $user->currentAccessToken()->delete();

        // Generate new token
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ];
    }
}
