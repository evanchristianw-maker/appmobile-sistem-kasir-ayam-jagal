<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\PreventBackHistory;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\HandleInertiaRequests::class,
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        ]);

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'prevent.back' => PreventBackHistory::class,
        ]);

        $middleware->redirectUsersTo('/dashboard');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Pengguna yang sudah login membuka halaman peran lain lewat tombol Back/Forward:
        // arahkan ke beranda perannya sendiri, bukan menampilkan kotak 403.
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            $user = $request->user();

            if ($response->getStatusCode() === 403 && $request->header('X-Inertia') && $user) {
                // Sesuaikan nilai peran dengan data di tabel users Anda
                $tujuan = $user->role === 'admin' ? '/dashboard' : '/cashier/transaksi';

                // Cegah perulangan bila yang diminta sudah halaman tujuan itu sendiri
                if (! $request->is(ltrim($tujuan, '/'))) {
                    return redirect($tujuan);
                }
            }

            return $response;
        });
    })->create(); 