<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Services\AuthService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class AuthController extends Controller
{
    use ApiResponseTrait;

    public function __construct(private AuthService $authService) {}

    public function login(LoginRequest $request)
    {
        try {
            return $this->authService->login($request->all());
        } catch (Throwable $e) {

            Log::error('AuthController login error: ' . $e->getMessage());

            return $this->fail('Something went wrong', 500);
        }
    }
}
