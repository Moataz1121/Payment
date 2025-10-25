<?php

namespace App\Services\Auth;

use App\DTOs\Auth\RegisterDTO;
use App\DTOs\Auth\LoginDTO;
use App\Models\User;
use App\Repositories\Auth\AuthRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(
        private AuthRepositoryInterface $authRepository
    ) {}

    public function register(RegisterDTO $dto)
    {
        $user = $this->authRepository->createUser([
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => $dto->password,
        ]);

        $token = $user->createToken('API Token')->accessToken;

        return ['user' => $user, 'token' => $token];
    }

    public function login(LoginDTO $dto)
    {
        $user = $this->authRepository->findUserByEmail($dto->email);

        if (!$user || !Hash::check($dto->password, $user->password)) {
            return null;
        }

        $token = $user->createToken('API Token')->accessToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function logout($user)
    {
        $user->token()->revoke();
    }
}
