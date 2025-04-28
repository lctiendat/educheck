<?php

namespace App\Services;

use App\Http\Resources\Auth\LoginResource;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class AuthService extends BaseService
{
    protected $repository;

    public function __construct(UserRepository $repository)
    {
        $this->repository = $repository;
    }

    public function login($request)
    {
        $credentials = $request->only('email', 'password');
        $user = $this->repository->findBy('email', $credentials['email']);
        if (!$user || !password_verify($credentials['password'], $user->password)) {
            throw new BadRequestHttpException(INVALID_CREDENTIALS_MESSAGE);
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        $data = new LoginResource([
            'user' => $user,
            'token' => $token,
        ]);
        return $data;
    }
}
