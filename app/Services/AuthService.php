<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function login(string $email, string $password): ?User
    {
        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return null;
        }

        return $user;
    }

    public function logout(User $user): void
    {
        $token = $user->tokens()->where('id', $user->currentAccessToken()->id)->first();

        if ($token) {
            $token->delete();
        }
    }
}
