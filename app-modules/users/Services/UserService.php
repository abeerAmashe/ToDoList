<?php

namespace App\Modules\Users\Services;

use App\Modules\Users\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserService
{
    protected UserRepository $repo;

    public function __construct(UserRepository $repo)
    {
        $this->repo = $repo;
    }

    public function register(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        return $this->repo->create($data);
    }

    public function login(string $email, string $password): string
    {
        $user = $this->repo->findByEmail($email);

        if (! $user || ! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }

        return $user->createToken('api-token')->plainTextToken;
    }

    public function findByEmail(string $email)
    {
        return $this->repo->findByEmail($email);
    }
}
