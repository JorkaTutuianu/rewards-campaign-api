<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Traits\ApiResponseTrait;
use Illuminate\Support\Facades\Hash;

class AuthService extends BaseService
{
    use ApiResponseTrait;

    public function __construct(UserRepository $userRepository)
    {
        parent::__construct($userRepository);
    }

    public function login(array $attributes)
    {
        $user = $this->repository->findByEmail($attributes['email']);

        if (!$user || !Hash::check($attributes['password'], $user->password)) {
            return $this->fail('Invalid credentials.', 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->success([
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }
}
