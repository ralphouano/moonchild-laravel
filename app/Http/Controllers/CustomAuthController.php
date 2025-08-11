<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;
use App\Mail\VerificationEmail;

class CustomAuthController extends Controller
{
    public function login(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required|string|min:1',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validation failed',
                    'fields' => $validator->errors()->toArray()
                ], 422);
            }

            $credentials = $request->only('email', 'password');
            $remember = $request->boolean('remember');

            // Check if user exists
            $user = User::where('email', $credentials['email'])->first();
            
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid email or password.',
                    'fields' => [
                        'cartLoginEmail' => 'Email not found',
                        'cartLoginPassword' => 'Invalid credentials'
                    ]
                ], 401);
            }

            // Check if email is verified (only for users who require verification)
            if ($user->requiresEmailVerification() && !$user->email_verified_at) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Please verify your email address before logging in. Check your inbox for a verification link.',
                    'requires_verification' => true,
                    'fields' => [
                        'cartLoginEmail' => 'Email not verified'
                    ]
                ], 403);
            }

            // Attempt authentication
            if (Auth::attempt($credentials, $remember)) {
                $request->session()->regenerate();
                
                // Determine redirect based on user role
                $redirectUrl = $user->role === 'admin' ? route('admin.dashboard') : route('home');
                
                return response()->json([
                    'status' => 'success',
                    'message' => 'Login successful',
                    'redirect' => $redirectUrl,
                    'user' => [
                        'id' => $user->id,
                        'first_name' => $user->first_name,
                        'last_name' => $user->last_name,
                        'email' => $user->email,
                        'role' => $user->role
                    ]
                ]);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'Invalid email or password.',
                'fields' => [
                    'cartLoginPassword' => 'Invalid password'
                ]
            ], 401);

        } catch (\Exception $e) {
            \Log::error('Login error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'An unexpected error occurred. Please try again.'
            ], 500);
        }
    }

    public function register(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8',
                'confirm_password' => 'required|string|same:password',
                'country' => 'required|string|max:255',
                'state' => 'required|string|max:255',
                'city' => 'required|string|max:255',
                'address' => 'required|string|max:500',
                'postal_code' => 'required|string|max:20',
                'phone_number' => 'nullable|string|max:20',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validation failed',
                    'fields' => $this->mapValidationErrors($validator->errors()->toArray())
                ], 422);
            }

            // Create user
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'country' => $request->country,
                'state' => $request->state,
                'city' => $request->city,
                'address' => $request->address,
                'postal_code' => $request->postal_code,
                'phone_number' => $request->phone_number,
                'role' => 'customer',
                'email_verification_token' => Str::random(60),
            ]);

            // Send verification email
            $mailStatus = 'success';
            $mailWarning = null;
            
            try {
                Mail::to($user->email)->send(new VerificationEmail($user));
            } catch (\Exception $mailError) {
                \Log::error('Mail sending failed: ' . $mailError->getMessage());
                $mailStatus = 'failed';
                $mailWarning = 'Account created but verification email could not be sent. Please contact support.';
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Registration successful! Please check your email to verify your account.',
                'mail_status' => $mailStatus,
                'mail_warning' => $mailWarning,
                'user_email' => $user->email
            ]);

        } catch (\Exception $e) {
            \Log::error('Registration error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'An unexpected error occurred. Please try again.'
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return response()->json([
                'status' => 'success',
                'message' => 'Logout successful'
            ]);

        } catch (\Exception $e) {
            \Log::error('Logout error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Logout failed. Please try again.'
            ], 500);
        }
    }

    public function resendVerification(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email|exists:users,email'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid email address'
                ], 422);
            }

            $user = User::where('email', $request->email)->first();

            // Check if user requires email verification
            if (!$user->requiresEmailVerification()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'This user does not require email verification'
                ], 400);
            }

            if ($user->email_verified_at) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Email is already verified'
                ], 400);
            }

            // Generate new verification token
            $user->email_verification_token = Str::random(60);
            $user->save();

            try {
                Mail::to($user->email)->send(new VerificationEmail($user));
                
                return response()->json([
                    'status' => 'success',
                    'message' => 'Verification email sent successfully'
                ]);
                
            } catch (\Exception $mailError) {
                \Log::error('Resend verification mail failed: ' . $mailError->getMessage());
                
                // For development, provide direct verification link
                $verificationUrl = route('verify.email', [
                    'id' => $user->id,
                    'token' => $user->email_verification_token
                ]);
                
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed to send verification email',
                    'link' => app()->environment('local') ? $verificationUrl : null
                ], 500);
            }

        } catch (\Exception $e) {
            \Log::error('Resend verification error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'An unexpected error occurred'
            ], 500);
        }
    }

    public function verifyEmail($id, $token)
    {
        try {
            $user = User::findOrFail($id);

            // Check if user requires email verification
            if (!$user->requiresEmailVerification()) {
                return redirect()->route('home')->with('error', 'This user does not require email verification');
            }

            if ($user->email_verification_token !== $token) {
                return redirect()->route('home')->with('error', 'Invalid verification link');
            }

            if ($user->email_verified_at) {
                return redirect()->route('home')->with('info', 'Email already verified');
            }

            $user->email_verified_at = now();
            $user->email_verification_token = null;
            $user->save();

            return redirect()->route('home')->with('success', 'Email verified successfully! You can now log in.');

        } catch (\Exception $e) {
            \Log::error('Email verification error: ' . $e->getMessage());
            return redirect()->route('home')->with('error', 'Email verification failed');
        }
    }

    private function mapValidationErrors($errors)
    {
        $mapped = [];
        foreach ($errors as $field => $messages) {
            $cartField = 'cartRegister' . ucfirst($field);
            $mapped[$cartField] = is_array($messages) ? $messages[0] : $messages;
        }
        return $mapped;
    }
}