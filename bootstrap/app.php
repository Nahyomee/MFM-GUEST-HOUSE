<?php

use App\Exceptions\LivewireException;
use App\Http\Middleware\AuthRedirect;
use App\Http\Middleware\GuestMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => AuthRedirect::class,
            'customer' => GuestMiddleware::class,
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, \Illuminate\Http\Request $request) {
            if ($request->header('X-Livewire')) {
                if (
                    $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface ||
                    $e instanceof \Illuminate\Session\TokenMismatchException
                ) {
                    abort($e->getStatusCode() ?? 500, $e->getMessage());
                }
            }
    
            return null;
        });
    })->create();
