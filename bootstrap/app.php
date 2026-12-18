<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        channels: __DIR__ . '/../routes/channels.php',
        health: '/up',
    )
    ->withSchedule(function (\Illuminate\Console\Scheduling\Schedule $schedule): void {
        $schedule->command('library:send-due-reminders')->dailyAt('07:00');
    })

    ->withMiddleware(function (Middleware $middleware): void {
        // Header keamanan untuk seluruh request Laravel
        $middleware->append(
            \App\Http\Middleware\SecurityHeaders::class
        );

        $middleware->web(append: [
            \App\Http\Middleware\PreventBackHistory::class,
            \App\Http\Middleware\PerformanceDiagnostics::class,
        ]);

        // Alias middleware untuk proteksi role
        $middleware->alias([
            'admin'     => \App\Http\Middleware\AdminMiddleware::class,
            'role.user' => \App\Http\Middleware\UserMiddleware::class,
            'member.only' => \App\Http\Middleware\MemberOnlyMiddleware::class,
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*'),
        );
    })->create();
