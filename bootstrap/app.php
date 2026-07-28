<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(function () {
        // Routes web
        Route::middleware('web')
            ->group(base_path('routes/web.php'));

        // Routes API
        Route::prefix('api')
            ->middleware('api')
            ->group(base_path('routes/api.php'));

        // Routes console
        require base_path('routes/console.php');
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(); // ✔ API stateless (Bearer Token)
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*')
                || $request->is('login')
                || $request->is('logout'),
        );
    })
    ->create();
