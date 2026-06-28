<?php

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
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException $e, $request) {
            $usuario = auth()->user();

            if ($usuario && $usuario->rol === 'Administrador') {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'No tienes permiso para acceder a esa sección.');
            }

            if ($usuario && $usuario->rol === 'Operario') {
                return redirect()->route('operario.dashboard')
                    ->with('error', 'No tienes permiso para acceder a esa sección.');
            }

            return redirect()->route('login');
        });
    })->create();
