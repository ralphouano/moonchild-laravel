<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Mail\VerificationEmail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Authenticate user login
     */
    public function authenticate(array $credentials, bool $remember = false): array
    {
        try {
            // Check if user exists
            $user = $this->userRepository->findByEmail($credentials['email']);
            
            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'Invalid email or password.',
                    'fields' => [
                        'cartLoginEmail' => 'Email not found',
                        'cartLoginPassword' => 'Invalid credentials'
                    ],
                    'status' => 401
                ];
            }

            // Check if email is verified
            if ($user->requiresEmailVerification() && !$user->email_verified_at) {
                return [
                    'success' => false,
                    'message' => 'Please verify your email address before logging in. Check your inbox for a verification link.',
                    'requires_verification' => true,
                    'fields' => [
                        'cartLoginEmail' => 'Email not verified'
                    ],
                    'status' => 403
                ];
            }

            // Attempt authentication
            if (Auth::attempt($credentials, $remember)) {
                request()->session()->regenerate();
                
                $redirectUrl = $user->role === 'admin' ? route('admin.dashboard') : route('home');
                
                return [
                    'success' => true,
                    'message' => 'Login successful',
                    'redirect' => $redirectUrl,
                    'user' => [
                        'id' => $user->id,
                        'first_name' => $user->first_name,
                        'last_name' => $user->last_name,
                        'email' => $user->email,
                        'role' => $user->role
                    ],
                    'status' => 200
                ];
            }

            return [
                'success' => false,
                'message' => 'Invalid email or password.',
                'fields' => [
                    'cartLoginPassword' => 'Invalid password'
                ],
                'status' => 401
            ];

        } catch (\Exception $e) {
            Log::error('Login error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An unexpected error occurred. Please try again.',
                'status' => 500
            ];
        }
    }

    /**
     * Register new user
     */
    public function register(array $data): array
    {
        try {
            // Validate required fields
            $requiredFields = ['first_name', 'last_name', 'email', 'password', 'country', 'state', 'city', 'address', 'postal_code'];
            $missingFields = [];
            
            foreach ($requiredFields as $field) {
                if (empty($data[$field])) {
                    $missingFields[] = $field;
                }
            }
            
            if (!empty($missingFields)) {
                return [
                    'success' => false,
                    'message' => 'Please fill in all required fields.',
                    'fields' => array_fill_keys($missingFields, 'This field is required'),
                    'status' => 422
                ];
            }
            
            // Validate email format
            if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
                return [
                    'success' => false,
                    'message' => 'Please enter a valid email address.',
                    'fields' => ['cartRegisterEmail' => 'Invalid email format'],
                    'status' => 422
                ];
            }
            
            // Check if email already exists
            if ($this->userRepository->emailExists($data['email'])) {
                return [
                    'success' => false,
                    'message' => 'This email address is already registered.',
                    'fields' => ['cartRegisterEmail' => 'Email already exists'],
                    'status' => 422
                ];
            }
            
            // Validate password strength
            if (strlen($data['password']) < 8) {
                return [
                    'success' => false,
                    'message' => 'Password must be at least 8 characters long.',
                    'fields' => ['cartRegisterPassword' => 'Password too short'],
                    'status' => 422
                ];
            }
            
            // Create user
            $user = $this->userRepository->create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'country' => $data['country'],
                'state' => $data['state'],
                'city' => $data['city'],
                'address' => $data['address'],
                'postal_code' => $data['postal_code'],
                'phone_number' => $data['phone_number'] ?? null,
                'role' => 'customer',
                'email_verification_token' => Str::random(60),
            ]);

            // Send verification email
            $mailStatus = 'success';
            $mailWarning = null;
            
            try {
                Mail::to($user->email)->send(new VerificationEmail($user));
            } catch (\Exception $mailError) {
                Log::error('Mail sending failed: ' . $mailError->getMessage());
                $mailStatus = 'failed';
                $mailWarning = 'Account created but verification email could not be sent. Please contact support.';
            }

            return [
                'success' => true,
                'message' => 'Registration successful! Please check your email to verify your account.',
                'mail_status' => $mailStatus,
                'mail_warning' => $mailWarning,
                'user_email' => $user->email
            ];

        } catch (\Exception $e) {
            Log::error('Registration error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An unexpected error occurred. Please try again.',
                'status' => 500
            ];
        }
    }

    /**
     * Logout user
     */
    public function logout(): array
    {
        try {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return [
                'success' => true,
                'message' => 'Logout successful'
            ];

        } catch (\Exception $e) {
            Log::error('Logout error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Logout failed. Please try again.',
                'status' => 500
            ];
        }
    }

    /**
     * Resend verification email
     */
    public function resendVerification(string $email): array
    {
        try {
            $user = $this->userRepository->findByEmail($email);
            
            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'Invalid email address',
                    'status' => 422
                ];
            }

            // Check if user requires email verification
            if (!$user->requiresEmailVerification()) {
                return [
                    'success' => false,
                    'message' => 'This user does not require email verification',
                    'status' => 400
                ];
            }

            if ($user->email_verified_at) {
                return [
                    'success' => false,
                    'message' => 'Email is already verified',
                    'status' => 400
                ];
            }

            // Generate new verification token
            $user->email_verification_token = Str::random(60);
            $user->save();

            try {
                Mail::to($user->email)->send(new VerificationEmail($user));
                
                return [
                    'success' => true,
                    'message' => 'Verification email sent successfully'
                ];
                
            } catch (\Exception $mailError) {
                Log::error('Resend verification mail failed: ' . $mailError->getMessage());
                
                // For development, provide direct verification link
                $verificationUrl = route('verify.email', [
                    'id' => $user->id,
                    'token' => $user->email_verification_token
                ]);
                
                return [
                    'success' => false,
                    'message' => 'Failed to send verification email',
                    'link' => app()->environment('local') ? $verificationUrl : null,
                    'status' => 500
                ];
            }

        } catch (\Exception $e) {
            Log::error('Resend verification error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An unexpected error occurred',
                'status' => 500
            ];
        }
    }

    /**
     * Verify email
     */
    public function verifyEmail(int $userId, string $token): array
    {
        try {
            $user = $this->userRepository->findById($userId);

            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'User not found',
                    'status' => 404
                ];
            }

            // Check if user requires email verification
            if (!$user->requiresEmailVerification()) {
                return [
                    'success' => false,
                    'message' => 'This user does not require email verification',
                    'status' => 400
                ];
            }

            if ($user->email_verification_token !== $token) {
                return [
                    'success' => false,
                    'message' => 'Invalid verification link',
                    'status' => 400
                ];
            }

            if ($user->email_verified_at) {
                return [
                    'success' => false,
                    'message' => 'Email already verified',
                    'status' => 400
                ];
            }

            $user->email_verified_at = now();
            $user->email_verification_token = null;
            $user->save();

            return [
                'success' => true,
                'message' => 'Email verified successfully! You can now log in.'
            ];

        } catch (\Exception $e) {
            Log::error('Email verification error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Email verification failed',
                'status' => 500
            ];
        }
    }

    /**
     * Map validation errors to cart fields
     */
    public function mapValidationErrors(array $errors): array
    {
        $mapped = [];
        foreach ($errors as $field => $messages) {
            $cartField = 'cartRegister' . ucfirst($field);
            $mapped[$cartField] = is_array($messages) ? $messages[0] : $messages;
        }
        return $mapped;
    }
}
