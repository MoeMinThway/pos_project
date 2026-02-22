<?php

use App\Http\Middleware\AdminMiddleWare;
use App\Http\Middleware\AuthenticatedMiddleware;
use App\Http\Middleware\SuperAdminMiddleware;
use App\Http\Middleware\UserMiddleWare;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
        $middleware->alias([
            'adminMiddleWare' => AdminMiddleWare::class,
            'userMiddleWare' => UserMiddleWare::class,
            'superAdminMiddleWare' => SuperAdminMiddleware::class,
           'authenticatedMiddleWare' => AuthenticatedMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
