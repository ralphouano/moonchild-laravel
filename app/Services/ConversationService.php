<?php

namespace App\Services;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection as SupportCollection;

class ConversationService
{
    /**
     * Get conversations for admin with optimized query
     */
    public function getAdminConversations(int $adminId, array $filters = []): SupportCollection
    {
        $filter = $filters['filter'] ?? 'all';
        $search = $filters['search'] ?? '';
        
        // Simplified approach - get unique user IDs first, then fetch details
        $userIds = Message::where(function($query) use ($adminId) {
            $query->where('sender_id', $adminId)
                  ->orWhere('receiver_id', $adminId);
        })->selectRaw('CASE WHEN sender_id = ? THEN receiver_id ELSE sender_id END as user_id', [$adminId])
        ->distinct()
        ->pluck('user_id')
        ->filter(function($id) use ($adminId) {
            return $id != $adminId;
        });
        
        $conversations = [];
        
        foreach ($userIds as $userId) {
            // Get last message in conversation
            $lastMessage = Message::where(function($query) use ($adminId, $userId) {
                $query->where('sender_id', $adminId)->where('receiver_id', $userId)
                      ->orWhere('sender_id', $userId)->where('receiver_id', $adminId);
            })->orderBy('created_at', 'desc')->first();
            
            // Get unread count
            $unreadCount = Message::where('sender_id', $userId)
                                 ->where('receiver_id', $adminId)
                                 ->where('is_read', 0)
                                 ->count();
            
            // Get user details
            $user = User::find($userId);
            
            if ($user && $lastMessage) {
                // Apply filters
                if ($filter === 'unread' && $unreadCount == 0) continue;
                if ($filter === 'read' && $unreadCount > 0) continue;
                
                // Apply search
                if ($search) {
                    $searchLower = strtolower($search);
                    $fullName = strtolower($user->first_name . ' ' . $user->last_name);
                    $email = strtolower($user->email);
                    if (strpos($fullName, $searchLower) === false && strpos($email, $searchLower) === false) {
                        continue;
                    }
                }
                
                $conversations[] = [
                    'sender_id' => $userId,
                    'sender_name' => $user->first_name . ' ' . $user->last_name,
                    'sender_email' => $user->email,
                    'last_message' => $lastMessage->content,
                    'last_message_time' => $lastMessage->created_at,
                    'unread_count' => $unreadCount,
                    'has_attachment' => !empty($lastMessage->attachment)
                ];
            }
        }
        
        // Sort by last message time
        usort($conversations, function($a, $b) {
            return strtotime($b['last_message_time']) - strtotime($a['last_message_time']);
        });
        
        return collect($conversations);
    }

    /**
     * Get conversation messages between admin and user
     */
    public function getConversationMessages(int $adminId, int $userId): Collection
    {
        return Message::with(['sender:id,first_name,last_name,email', 'receiver:id,first_name,last_name,email'])
            ->where(function($query) use ($adminId, $userId) {
                $query->where('sender_id', $adminId)->where('receiver_id', $userId)
                      ->orWhere('sender_id', $userId)->where('receiver_id', $adminId);
            })
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Mark messages as read
     */
    public function markMessagesAsRead(int $senderId, int $receiverId): int
    {
        return Message::where('sender_id', $senderId)
                     ->where('receiver_id', $receiverId)
                     ->where('is_read', 0)
                     ->update(['is_read' => 1]);
    }

    /**
     * Get unread message count for user
     */
    public function getUnreadCount(int $userId): int
    {
        $adminId = User::where('role', 'admin')->first()?->id ?? 1;
        
        return Message::where('sender_id', $adminId)
                     ->where('receiver_id', $userId)
                     ->where('is_read', 0)
                     ->count();
    }
}
