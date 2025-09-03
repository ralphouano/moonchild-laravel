<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StaffMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (! Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }

            return redirect()->route('admin.login');
        }

        // Check if user is admin or staff
        if (! in_array(Auth::user()->role, ['admin', 'staff'])) {
            // Log unauthorized access attempt
            \Log::warning('Unauthorized staff access attempt', [
                'user_id' => Auth::id(),
                'user_email' => Auth::user()->email,
                'user_role' => Auth::user()->role,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'requested_url' => $request->fullUrl(),
            ]);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Access denied. Staff privileges required.'], 403);
            }

            return redirect()->route('admin.login')->with('error', 'Access denied. Staff privileges required.');
        }

        // Log successful staff access
        \Log::info('Staff access granted', [
            'staff_id' => Auth::id(),
            'staff_email' => Auth::user()->email,
            'staff_role' => Auth::user()->role,
            'ip' => $request->ip(),
            'requested_url' => $request->fullUrl(),
        ]);

        return $next($request);
    }
}
