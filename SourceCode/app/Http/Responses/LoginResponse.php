<?php

namespace App\Http\Responses;

use App\Models\User;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Symfony\Component\HttpFoundation\Response;


class LoginResponse implements LoginResponseContract
{
   public function toResponse($request): Response
    {
        $user = $request->user();

        return match ($user->role) {
            User::ROLE_ADMIN => redirect()->intended('/admin/dashboard'),
            User::ROLE_HOSPITAL => redirect()->intended('/hospital/dashboard'),
            User::ROLE_PARENT => redirect()->route('parent.dashboard'),
            default => redirect()->intended('/dashboard'),
        };
    }
}
