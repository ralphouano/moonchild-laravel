<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use App\Http\Resources\ConversationResource;
use App\Http\Resources\MessageResource;
use App\Http\Resources\UserResource;
use App\Services\ConversationService;
use App\Http\Requests\MessageSendRequest;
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
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send message: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Provide lightweight users list for the admin UI
    public function listUsers()
    {
        $users = User::select('id','first_name','last_name','email')
            ->orderBy('first_name')
            ->get();
        
        return response()->json([
            'status' => 'success',
            'users' => UserResource::collection($users),
        ]);
    }
    
    public function markAsRead(Request $request, Message $message)
    {
        try {
            $message->update(['is_read' => true]);
            
            return response()->json([
                'status' => 'success',
                'message' => 'Message marked as read'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to mark message as read: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function showConversation(User $user)
    {
        $messages = $this->conversationService->getConversationMessages(auth()->id(), $user->id);
        $this->conversationService->markMessagesAsRead($user->id, auth()->id());
        
        return view('admin.messages.conversation', compact('user', 'messages'));
    }
}
