<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware(['web', 'auth', 'role:admin'])
                ->prefix('admin')->name('admin.')
                ->group(base_path('routes/admin.php'));

            Route::middleware(['web', 'auth', 'role:sekretaris,sekretaris_2'])
                ->prefix('sekretaris')->name('sekretaris.')
                ->group(base_path('routes/sekretaris.php'));

            Route::middleware(['web', 'auth', 'role:bendahara,bendahara_2'])
                ->prefix('bendahara')->name('bendahara.')
                ->group(base_path('routes/bendahara.php'));

            Route::middleware(['web', 'auth', 'role:ketua,wakil_ketua'])
                ->prefix('ketua')->name('ketua.')
                ->group(base_path('routes/ketua.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        $middleware->redirectUsersTo(function () {
            /** @var \App\Models\User|null $user */
            $user = Auth::user();

            return $user?->dashboardUrl() ?? route('home');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();