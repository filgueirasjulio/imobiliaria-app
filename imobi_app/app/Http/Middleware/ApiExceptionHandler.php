<?php

namespace App\Http\Middleware;

use Closure;
use App\Exceptions\ApiException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApiExceptionHandler
{
    public function handle(Request $request, Closure $next)
    {
        try {
            return $next($request);
        } catch (ApiException $e) {
            $payload = [
                'error' => true,
                'message' => $e->getMessage(),
            ];

            return response()->json($payload, $e->getStatus());
        }
    }
}
