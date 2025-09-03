<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminOnlyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }

            return redirect()->route('admin.login');
        }

        // Check if user is admin only (not staff)
        if (Auth::user()->role !== 'admin') {
            // Log unauthorized access attempt
            \Log::warning('Unauthorized admin-only access attempt', [
                'user_id' => Auth::id(),
                'user_email' => Auth::user()->email,
                'user_role' => Auth::user()->role,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'requested_url' => $request->fullUrl(),
            ]);

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json(['message' => 'Access denied. Admin privileges required.'], 403);
            }

            // For web requests, redirect to dashboard with error
            return redirect()->route('admin.dashboard')->with('error', 'Access denied. Admin privileges required.');
        }

        // Log successful admin-only access
        \Log::info('Admin-only access granted', [
            'admin_id' => Auth::id(),
            'admin_email' => Auth::user()->email,
            'ip' => $request->ip(),
            'requested_url' => $request->fullUrl(),
        ]);

        return $next($request);
    }
}
