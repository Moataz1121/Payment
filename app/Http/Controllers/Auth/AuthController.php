<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\AuthService;
use App\DTOs\Auth\RegisterDTO;
use App\DTOs\Auth\LoginDTO;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService) {}

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $dto = new RegisterDTO($data);
        $result = $this->authService->register($dto);

        return response()->json([
            'message' => 'User registered successfully',
            'token' => $result['token'],
            'statusCode' => 201
        ] , 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $dto = new LoginDTO($data);
        $result = $this->authService->login($dto);

        if (!$result) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        return response()->json([
           'message' => 'User logged in successfully',
           'token' => $result['token'],
           'statusCode' => 200
        ],200);
    }

    public function logout(Request $request)
    {
        $user = $request->user();
        $this->authService->logout($user);

        return response()->json(['message' => 'Logged out successfully'], 200);
    }
}
