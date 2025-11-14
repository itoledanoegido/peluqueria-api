<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

    $middleware->statefulApi(); // Dejamos esta para el login

    // AÑADIMOS ESTA LÍNEA (con la sintaxis correcta)
    $middleware->prepend([
        \App\Http\Middleware\HandleManualCors::class,
    ]);

})
    ->withExceptions(function (Exceptions $exceptions) {
        // ...
    })->create();
