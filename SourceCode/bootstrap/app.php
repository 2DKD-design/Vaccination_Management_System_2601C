<?php

use App\Http\Middleware\EnsureAdminRole;
use App\Http\Middleware\EnsureHospitalRole;
use App\Http\Middleware\EnsureParentRole;
use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'hospital.role' => EnsureHospitalRole::class,
            'parent.role' => EnsureParentRole::class,
            'admin.role' => EnsureAdminRole::class,
        ]);

        $middleware->redirectUsersTo(function ($request) {
            return match ($request->user()?->role) {
                User::ROLE_HOSPITAL => route('hospital.dashboard'),
                User::ROLE_ADMIN => '/admin/dashboard',
                User::ROLE_PARENT => route('parent.dashboard'),
                default => '/',
            };
        });

        $middleware->redirectGuestsTo(fn ($request) =>
            $request->is('hospital/*') ? route('login.hospital') : route('login.parent'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
