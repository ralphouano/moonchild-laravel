<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Show admin login form
     */
    public function showLoginForm()
    {
        // Redirect if already logged in as admin
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect('/admin/dashboard');
        }
        
        return view('admin.auth.login');
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:4',
        ]);

        $credentials = $request->only('email', 'password');
        
        // Check if user exists and is admin
        $user = User::where('email', $credentials['email'])->first();
        
        if (!$user || $user->role !== 'admin') {
            throw ValidationException::withMessages([
                'email' => 'Invalid admin credentials.',
            ]);
        }



        // Attempt authentication
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            // Clear any intended URL to prevent redirect loops
            $request->session()->forget('url.intended');
            
            // Set explicit admin redirect
            $request->session()->put('admin_redirect', '/admin/dashboard');
            
            // Log admin login
            \Log::info('Admin login successful', [
                'admin_id' => $user->id,
                'admin_email' => $user->email,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            // Force redirect to admin dashboard
            \Log::info('Admin login redirecting to dashboard', [
                'redirect_url' => '/admin/dashboard',
                'session_id' => $request->session()->getId()
            ]);
            
            return redirect('/admin/dashboard')->with('status', 'Admin login successful');
        }

        throw ValidationException::withMessages([
            'email' => 'Invalid admin credentials.',
        ]);
    }

    /**
     * Handle admin logout
     */
    public function logout(Request $request)
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            \Log::info('Admin logout', [
                'admin_id' => Auth::id(),
                'admin_email' => Auth::user()->email,
                'ip' => $request->ip()
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }


}
