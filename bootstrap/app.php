<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
// Remove: use Illuminate\Http\Middleware\HandleCors; // No longer needed here

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Add HandleCors specifically to the web and api groups
        // This ensures it runs once for web/api requests, not globally for everything
        $middleware->appendToGroup('web', \Illuminate\Http\Middleware\HandleCors::class);
        $middleware->appendToGroup('api', \Illuminate\Http\Middleware\HandleCors::class);

        // Or, if you want to be more specific and add it to the default group (often used for web routes)
        // $middleware->append(\Illuminate\Http\Middleware\HandleCors::class); // This is less ideal than group-specific
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
