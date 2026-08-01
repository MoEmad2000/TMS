<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Hashing\Hasher;
use Illuminate\Hashing\HashManager;
use Illuminate\Validation\UnauthorizedException;

class AuthService
{
    public function __construct(protected Hasher $hasher)
    {
    }

    public function register(array $data): array
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $this->hasher->make($data['password']),
        ]);

        $token = $user->createToken($data['device_name'] ?? 'api-token')->plainTextToken;

        return ['user' => $user, 'token' => $token];
    }

    public function login(array $data): array
    {
        $user = User::where('email', $data['email'])->first();

        if (! $user || ! $this->hasher->check($data['password'], $user->password)) {
            throw new UnauthorizedException('The provided credentials are incorrect.');
        }

        $token = $user->createToken($data['device_name'] ?? 'api-token')->plainTextToken;

        return ['user' => $user, 'token' => $token];
    }

    public function logout(?User $user): void
    {
        if (! $user) {
            return;
        }

        $user->currentAccessToken()?->delete();
    }
}
