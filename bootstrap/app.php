<?php

use App\Http\Middleware\EnsureMemberActive;
use App\Http\Middleware\RecordSiteVisit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'member.active' => EnsureMemberActive::class,
        ]);

        $middleware->web(append: [
            RecordSiteVisit::class,
        ]);

        $middleware->redirectGuestsTo(fn (Request $request) => $request->routeIs('member.*', 'login', 'register', 'daftar', 'google.*')
            ? route('login')
            : route('admin.login'));

        $middleware->redirectUsersTo(fn (Request $request) => $request->routeIs('member.*', 'login', 'register', 'daftar', 'google.*')
            ? route('member.dashboard')
            : route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
