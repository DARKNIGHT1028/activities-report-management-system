<?php
// =============================
// AdminMiddleware.php
// Middleware to restrict access to admin-only routes
// =============================

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware to restrict access to admin-only routes.
 * Checks if the user is authenticated and has the admin role.
 */
class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Checks if the user is authenticated and has the admin role.
     * Returns 403 if not admin.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated and has admin role
        if (!$request->user() || $request->user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Access denied. Admin privileges required.'
            ], 403);
        }
        // Allow request to proceed
        return $next($request);
    }
}
