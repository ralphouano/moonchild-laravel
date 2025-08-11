<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Http\Resources\ConversationResource;
use App\Http\Resources\MessageResource;
use App\Http\Resources\UserResource;
use App\Services\ConversationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMessageController extends Controller
{
    protected $conversationService;
    
    public function __construct(ConversationService $conversationService)
    {
        $this->conversationService = $conversationService;
    }

    public function index()
    {
        return view('admin.messages.index');
    }
    
    public function getConversations(Request $request)
    {
        $filters = [
            'filter' => $request->get('filter', 'all'),
            'search' => $request->get('search', '')
        ];
        
        $conversations = $this->conversationService->getAdminConversations(
            auth()->id(), 
            $filters
        );
        
        return response()->json([
            'status' => 'success',
            'conversations' => ConversationResource::collection($conversations)
        ]);
    }
    
    public function getConversation(Request $request)
    {
        $userId = $request->get('user_id');
        $user = User::findOrFail($userId);
        
        $messages = $this->conversationService->getConversationMessages(auth()->id(), $userId);
        $this->conversationService->markMessagesAsRead($userId, auth()->id());
        
        return response()->json([
            'status' => 'success',
            'user' => new UserResource($user),
            'messages' => MessageResource::collection($messages)
        ]);
    }
    
    public function sendMessage(MessageSendRequest $request)
    {
        try {
            
            // Create the message with content (or fallback text if empty)
            $content = $request->input('content');
            if (empty($content) && $request->hasFile('attachment')) {
                $content = '[Attachment]';
            }
            
            $message = Message::create([
                'sender_id' => auth()->id(),
                'receiver_id' => $request->input('receiver_id'),
                'content' => $content,
                'is_read' => false,
            ]);
            
            // Handle file attachment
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
                'data' => new MessageResource($message->load(['sender', 'receiver']))
            ]);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Message send error: ' . $e->getMessage(), [
                'user_id' => auth()->id(),
                'receiver_id' => $request->input('receiver_id'),
                'has_file' => $request->hasFile('attachment'),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send message: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function getUsers()
    {
        $users = User::where('role', 'customer')
                    ->select('id', 'first_name', 'last_name', 'email')
                    ->get();
        
        return response()->json([
            'status' => 'success',
            'users' => UserResource::collection($users)
        ]);
    }
}
