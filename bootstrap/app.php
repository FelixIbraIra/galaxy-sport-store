<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'api/midtrans/callback', // Biarkan jalur ini lewat tanpa token
        ]);

        // 👇 SATPAM PINTAR (Mencegah user yang sudah login iseng ke halaman /login) 👇
        $middleware->redirectUsersTo(function (Request $request) {
            $user = Auth::user();

            if ($user->role === 'courier') {
                return route('courier.dashboard');
            }

            if (in_array($user->role, ['admin', 'owner', 'stock'])) {
                return '/admin';
            }

            // Jika pembeli biasa
            return '/';
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();