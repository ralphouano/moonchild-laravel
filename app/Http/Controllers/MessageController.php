<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Http\Resources\MessageResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class MessageController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return view('messages.index');
    }

    public function getMessages()
    {
        if (!Auth::check()) {
            return response()->json(['status' => 'error', 'message' => 'Not logged in']);
        }

        try {
            $user_id = Auth::id();
            $admin_id = User::where('role', 'admin')->first()->id ?? 1; // Default admin ID

            // Get conversation messages
            $messages = Message::with(['sender'])
                ->where(function($query) use ($user_id, $admin_id) {
                    $query->where('sender_id', $user_id)
                          ->where('receiver_id', $admin_id);
                })
                ->orWhere(function($query) use ($user_id, $admin_id) {
                    $query->where('sender_id', $admin_id)
                          ->where('receiver_id', $user_id);
                })
                ->orderBy('created_at', 'asc')
                ->get();

            // Mark messages as read
            Message::where('sender_id', $admin_id)
                   ->where('receiver_id', $user_id)
                   ->where('is_read', false)
                   ->update(['is_read' => true]);

            return response()->json([
                'status' => 'success',
                'user' => Auth::user(),
                'messages' => MessageResource::collection($messages)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to load messages: ' . $e->getMessage()
            ], 500);
        }
    }

    public function sendMessage(Request $request)
    {
        try {
            // Check authentication first
            if (!Auth::check()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Authentication required'
                ], 401);
            }

            // Manual validation for better error handling
            $validator = \Validator::make($request->all(), [
                'content' => 'required_without:attachment|string|max:1000',
                'attachment' => 'nullable|file|max:5120|mimes:pdf,doc,docx,txt,jpg,jpeg,png,webp'
            ], [
                'content.required_without' => 'Message content is required when no attachment is provided.',
                'content.max' => 'Message content cannot exceed 1000 characters.',
                'attachment.file' => 'Attachment must be a valid file.',
                'attachment.max' => 'Attachment size cannot exceed 5MB.',
                'attachment.mimes' => 'Attachment must be a PDF, Word document, text file, or image (JPG, PNG, WebP).'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $sender_id = Auth::id();
            $admin = User::where('role', 'admin')->first();
            
            if (!$admin) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No admin user found'
                ], 500);
            }

            $content = $request->input('content', '');

            // Create the message with content (or fallback text if empty)
            if (empty($content) && $request->hasFile('attachment')) {
                $content = '[Attachment]';
            }
            
            $message = Message::create([
                'sender_id' => $sender_id,
                'receiver_id' => $admin->id,
                'content' => $content,
                'is_read' => false,
            ]);

            // Handle file upload
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $originalName = $file->getClientOriginalName();
                $hashedName = $file->hashName();
                $storedPath = $file->storeAs('messages', $hashedName, 'public');
                $message->update([
                    'attachment' => $storedPath,
                    'original_filename' => $originalName
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Message sent successfully',
                'data' => [
                    'id' => $message->id,
                    'content' => $message->content,
                    'created_at' => $message->created_at
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Message send error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send message: ' . $e->getMessage(),
                'debug' => [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'auth_check' => Auth::check(),
                    'user_id' => Auth::id()
                ]
            ], 500);
        }
    }

    public function getUnreadCount()
    {
        if (!Auth::check()) {
            return response()->json(['count' => 0]);
        }

        $user_id = Auth::id();
        $admin_id = User::where('role', 'admin')->first()->id ?? 1;

        $count = Message::where('sender_id', $admin_id)
                       ->where('receiver_id', $user_id)
                       ->where('is_read', false)
                       ->count();

        return response()->json(['count' => $count]);
    }
}
