<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOrSalesMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated.',
                'data' => null,
            ], 401);
        }

        $userRole = auth()->user()->role;

        if (! in_array($userRole, ['admin', 'sales'])) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized. Admin or Sales access required.',
                'data' => null,
            ], 403);
        }

        return $next($request);
    }
}
