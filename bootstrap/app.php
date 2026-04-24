<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middlewares\RoleMiddleware;
use Spatie\Permission\Middlewares\PermissionMiddleware;
use Spatie\Permission\Middlewares\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Illuminate\Foundation\Configuration\Middleware $middleware): void {
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'ensure.coach' => \App\Http\Middleware\EnsureCoachProfile::class,
            'ensure.member' => \App\Http\Middleware\EnsureMemberProfile::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);
    })
    
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->report(function (\Throwable $e) {
            // Log critical/error exceptions to database for admin review
            try {
                if (!$e instanceof \Illuminate\Validation\ValidationException
                    && !$e instanceof \Illuminate\Auth\AuthenticationException
                    && !$e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException
                    && !$e instanceof \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException
                ) {
                    \App\Models\SystemErrorLog::create([
                        'level'       => 'error',
                        'message'     => \Illuminate\Support\Str::limit($e->getMessage(), 1000),
                        'file'        => $e->getFile(),
                        'line'        => $e->getLine(),
                        'trace'       => \Illuminate\Support\Str::limit($e->getTraceAsString(), 5000),
                        'url'         => request()->fullUrl(),
                        'method'      => request()->method(),
                        'user_id'     => auth()->id(),
                        'ip_address'  => request()->ip(),
                        'occurred_at' => now(),
                    ]);
                }
            } catch (\Throwable $logException) {
                // Prevent infinite loop if DB logging fails
            }
        });
    })
    ->create();
