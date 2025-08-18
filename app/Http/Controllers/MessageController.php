<?php

namespace App\Http\Controllers;

use App\Services\MessageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    protected $messageService;

    public function __construct(MessageService $messageService)
    {
        $this->messageService = $messageService;
    }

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

        $result = $this->messageService->getConversationMessages(Auth::id(), 1); // 1 is admin ID
        
        if ($result['success']) {
            return response()->json([
                'status' => 'success',
                'user' => Auth::user(),
                'messages' => $result['messages']
            ]);
        }
        
        return response()->json([
            'status' => 'error',
            'message' => $result['message']
        ], $result['status'] ?? 500);
    }

    public function sendMessage(Request $request)
    {
        $result = $this->messageService->sendMessage($request->all(), $request);
        
        if ($result['success']) {
            return response()->json([
                'status' => 'success',
                'message' => $result['message'],
                'data' => $result['data']
            ]);
        }
        
        return response()->json([
            'status' => 'error',
            'message' => $result['message'],
            'errors' => $result['errors'] ?? null
        ], $result['status'] ?? 500);
    }

    public function getUnreadCount()
    {
        if (!Auth::check()) {
            return response()->json(['count' => 0]);
        }

        $result = $this->messageService->getUnreadCount(Auth::id());
        
        if ($result['success']) {
            return response()->json(['count' => $result['count']]);
        }
        
        return response()->json(['count' => 0]);
    }
}
