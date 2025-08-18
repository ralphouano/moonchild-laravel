<?php

namespace App\Repositories;

use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class MessageRepository
{
    protected $model;

    public function __construct(Message $model)
    {
        $this->model = $model;
    }

    /**
     * Get conversation messages between two users
     */
    public function getConversationMessages(int $userId1, int $userId2): Collection
    {
        return $this->model->with(['sender'])
            ->where(function($query) use ($userId1, $userId2) {
                $query->where('sender_id', $userId1)
                      ->where('receiver_id', $userId2);
            })
            ->orWhere(function($query) use ($userId1, $userId2) {
                $query->where('sender_id', $userId2)
                      ->where('receiver_id', $userId1);
            })
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Mark messages as read
     */
    public function markMessagesAsRead(int $senderId, int $receiverId): int
    {
        return $this->model->where('sender_id', $senderId)
                           ->where('receiver_id', $receiverId)
                           ->where('is_read', false)
                           ->update(['is_read' => true]);
    }

    /**
     * Get unread message count
     */
    public function getUnreadCount(int $senderId, int $receiverId): int
    {
        return $this->model->where('sender_id', $senderId)
                           ->where('receiver_id', $receiverId)
                           ->where('is_read', false)
                           ->count();
    }

    /**
     * Create a new message
     */
    public function create(array $data): Message
    {
        return $this->model->create($data);
    }

    /**
     * Update message
     */
    public function update(Message $message, array $data): bool
    {
        return $message->update($data);
    }

    /**
     * Get recent customer inquiries
     */
    public function getRecentCustomerInquiries(int $limit = 3): Collection
    {
        return $this->model->with(['sender'])
            ->whereHas('sender', function($query) {
                $query->where('role', '!=', 'admin');
            })
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get messages by sender
     */
    public function getBySender(int $senderId, int $limit = null): Collection
    {
        $query = $this->model->with(['receiver'])
            ->where('sender_id', $senderId)
            ->orderBy('created_at', 'desc');
        
        if ($limit) {
            $query->limit($limit);
        }
        
        return $query->get();
    }
}
