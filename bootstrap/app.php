<?php

use App\Http\Middleware\CheckBanned;
use App\Http\Middleware\LeereAntwort;
use App\Http\Middleware\SetzeSprache;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/home');
        $middleware->alias([
            'checkbanned' => CheckBanned::class,
            '2fa' => PragmaRX\Google2FALaravel\Middleware::class,
        ]);
        $middleware->web(append: [SetzeSprache::class, LeereAntwort::class]);
        $middleware->encryptCookies(except: [App\Support\Sprache::COOKIE]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
