<?php

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // 404 - HTTP Not Found (routes / model binding)
        $exceptions->render(function (NotFoundHttpException $e, $request) {
            return response()->json([
                'status' => [
                    'code' => Response::HTTP_NOT_FOUND,
                    'text' => __('Resource not found.'),
                ],
            ], Response::HTTP_NOT_FOUND);
        });

        // 404 - Model not found
        $exceptions->render(function (ModelNotFoundException $e, $request) {
            return response()->json([
                'status' => [
                    'code' => Response::HTTP_NOT_FOUND,
                    'text' => Response::$statusTexts[Response::HTTP_NOT_FOUND],
                ],
            ], Response::HTTP_NOT_FOUND);
        });

        // 422 - Validation
        $exceptions->render(function (ValidationException $e, $request) {
            return response()->json([
                'status' => [
                    'code' => Response::HTTP_UNPROCESSABLE_ENTITY,
                    'text' => __('Please review the data to continue.'),
                ],
                'errors' => $e->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        });

        // 403 - Access denied (middleware / policies)
        $exceptions->render(function (AccessDeniedHttpException $e, $request) {
            return response()->json([
                'status' => [
                    'code' => Response::HTTP_FORBIDDEN,
                    'text' => __('You do not have permission to access this resource.'),
                ],
            ], Response::HTTP_FORBIDDEN);
        });

        // AuthorizationException (Request / Policy)
        $exceptions->render(function (AuthorizationException $e, $request) {
            return response()->json([
                'status' => [
                    'code' => Response::HTTP_FORBIDDEN,
                    'text' => __('You do not have permission to access this resource.'),
                ],
            ], Response::HTTP_FORBIDDEN);
        });
    })->create();
