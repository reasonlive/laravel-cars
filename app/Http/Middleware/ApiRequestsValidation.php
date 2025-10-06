<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiRequestsValidation
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-1C-ACCESS-KEY');

        if (!$apiKey || $apiKey !== env('1C_API_KEY')) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
