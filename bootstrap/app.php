<?php

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
        $exceptions->renderable(function (ValidationException $exception) {
            return response()->json([
                'mesagge' => 'Validation errors',
                'statusCode' => 422,
                'errors' => collect($exception->errors())->flatten()->toArray(),
                'data' => null
            ], 422);
        });


        $exceptions->renderable(function (AuthenticationException $exception) {
            return response()->json([
                'mesagge' => 'Unauthenticated',
                'statusCode' => 401,
                'errors' => null,
                'data' => null
            ], 401);
        });
    })->create();
