<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;

class CustomAuthController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        $result = $this->userService->authenticate($credentials, $remember);
        
        if ($result['success']) {
            return response()->json([
                'status' => 'success',
                'message' => $result['message'],
                'redirect' => $result['redirect'],
                'user' => $result['user']
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => $result['message'],
            'fields' => $result['fields'] ?? null,
            'requires_verification' => $result['requires_verification'] ?? false
        ], $result['status'] ?? 401);
    }

    public function register(Request $request)
    {
        $result = $this->userService->register($request->all());
        
        if ($result['success']) {
            return response()->json([
                'status' => 'success',
                'message' => $result['message'],
                'mail_status' => $result['mail_status'],
                'mail_warning' => $result['mail_warning'],
                'user_email' => $result['user_email']
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => $result['message'],
            'fields' => $result['fields'] ?? null
        ], $result['status'] ?? 500);
    }

    public function logout(Request $request)
    {
        $result = $this->userService->logout();
        
        if ($result['success']) {
            return response()->json([
                'status' => 'success',
                'message' => $result['message']
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => $result['message']
        ], $result['status'] ?? 500);
    }

    public function resendVerification(Request $request)
    {
        $result = $this->userService->resendVerification($request->email);
        
        if ($result['success']) {
            return response()->json([
                'status' => 'success',
                'message' => $result['message']
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => $result['message'],
            'link' => $result['link'] ?? null
        ], $result['status'] ?? 500);
    }

    public function verifyEmail($id, $token)
    {
        $result = $this->userService->verifyEmail($id, $token);
        
        if ($result['success']) {
            return redirect()->route('home')->with('success', $result['message']);
        }

        return redirect()->route('home')->with('error', $result['message']);
    }
}