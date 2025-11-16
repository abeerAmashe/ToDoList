<?php

namespace App\Modules\Users\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Modules\Users\Services\UserService;
use App\Helpers\ApiResponse; // نفترض أنك صنعتها
use App\Modules\Users\Resources\UserResource; // <--- نضيف الاستدعاء
use App\Modules\Users\Http\Requests\RegisterUserRequest;
use App\Modules\Users\Http\Requests\LoginUserRequest;

class AuthController extends Controller
{
    protected UserService $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }


    public function register(RegisterUserRequest $request)
    {
        $data = $request->validated();
        $user = $this->service->register($data);
        $token = $user->createToken('api-token')->plainTextToken;

        return ApiResponse::success([
            'user' => new UserResource($user),
            'token' => $token,
        ], 'User registered successfully', 201);
    }

    public function login(LoginUserRequest $request)
    {
        $data = $request->validated();

        try {
            $token = $this->service->login($data['email'], $data['password']);
            $user = $this->service->findByEmail($data['email']);

            return ApiResponse::success([
                'user' => new UserResource($user),
                'token' => $token,
            ], 'Login successful');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return ApiResponse::error('Invalid credentials.', 401);
        }
    }
}
