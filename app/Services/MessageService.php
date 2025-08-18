<?php

namespace App\Services;

use App\Repositories\MessageRepository;
use App\Repositories\UserRepository;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class MessageService
{
    protected $messageRepository;
    protected $userRepository;

    public function __construct(MessageRepository $messageRepository, UserRepository $userRepository)
    {
        $this->messageRepository = $messageRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Get conversation messages between two users
     */
    public function getConversationMessages(int $userId1, int $userId2): array
    {
        try {
            $messages = $this->messageRepository->getConversationMessages($userId1, $userId2);
            
            // Mark messages as read
            $this->messageRepository->markMessagesAsRead($userId2, $userId1);

            return [
                'success' => true,
                'messages' => $messages
            ];
        } catch (\Exception $e) {
            Log::error('Failed to load messages: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to load messages: ' . $e->getMessage(),
                'status' => 500
            ];
        }
    }

    /**
     * Send a new message
     */
    public function sendMessage(array $data, Request $request): array
    {
        try {
            // Manual validation for better error handling
            $validator = Validator::make($data, [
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
                return [
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                    'status' => 422
                ];
            }

            $senderId = Auth::id();
            $admin = $this->userRepository->findAdmin();
            
            if (!$admin) {
                return [
                    'success' => false,
                    'message' => 'No admin user found',
                    'status' => 500
                ];
            }

            $content = $data['content'] ?? '';

            // Create the message with content (or fallback text if empty)
            if (empty($content) && $request->hasFile('attachment')) {
                $content = '[Attachment]';
            }
            
            $message = $this->messageRepository->create([
                'sender_id' => $senderId,
                'receiver_id' => $admin->id,
                'content' => $content,
                'is_read' => false,
            ]);

            // Handle file upload
            if ($request->hasFile('attachment')) {
                $attachmentData = $this->handleFileUpload($request->file('attachment'));
                $this->messageRepository->update($message, $attachmentData);
            }

            return [
                'success' => true,
                'message' => 'Message sent successfully',
                'data' => [
                    'id' => $message->id,
                    'content' => $message->content,
                    'created_at' => $message->created_at
                ]
            ];
        } catch (\Exception $e) {
            Log::error('Message send error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            return [
                'success' => false,
                'message' => 'Failed to send message: ' . $e->getMessage(),
                'debug' => [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'auth_check' => Auth::check(),
                    'user_id' => Auth::id()
                ],
                'status' => 500
            ];
        }
    }

    /**
     * Get unread message count
     */
    public function getUnreadCount(int $userId): array
    {
        try {
            $admin = $this->userRepository->findAdmin();
            if (!$admin) {
                return [
                    'success' => false,
                    'count' => 0,
                    'message' => 'No admin user found'
                ];
            }

            $count = $this->messageRepository->getUnreadCount($admin->id, $userId);

            return [
                'success' => true,
                'count' => $count
            ];
        } catch (\Exception $e) {
            Log::error('Failed to get unread count: ' . $e->getMessage());
            return [
                'success' => false,
                'count' => 0,
                'message' => 'Failed to get unread count'
            ];
        }
    }

    /**
     * Get recent customer inquiries
     */
    public function getRecentCustomerInquiries(int $limit = 3): array
    {
        try {
            $inquiries = $this->messageRepository->getRecentCustomerInquiries($limit);
            
            return [
                'success' => true,
                'inquiries' => $inquiries
            ];
        } catch (\Exception $e) {
            Log::error('Failed to get recent inquiries: ' . $e->getMessage());
            return [
                'success' => false,
                'inquiries' => collect(),
                'message' => 'Failed to get recent inquiries'
            ];
        }
    }

    /**
     * Handle file upload for message attachments
     */
    private function handleFileUpload($file): array
    {
        $originalName = $file->getClientOriginalName();
        $hashedName = $file->hashName();
        $storedPath = $file->storeAs('messages', $hashedName, 'public');
        
        return [
            'attachment' => $storedPath,
            'original_filename' => $originalName
        ];
    }

    /**
     * Get admin conversations with filters
     */
    public function getAdminConversations(int $adminId, array $filters = []): array
    {
        try {
            // This would typically use a more complex query to get unique conversations
            // For now, we'll return a basic structure
            $conversations = collect(); // Placeholder for conversation logic
            
            return [
                'success' => true,
                'conversations' => $conversations
            ];
        } catch (\Exception $e) {
            Log::error('Failed to get admin conversations: ' . $e->getMessage());
            return [
                'success' => false,
                'conversations' => collect(),
                'message' => 'Failed to get conversations'
            ];
        }
    }

    /**
     * Mark messages as read
     */
    public function markMessagesAsRead(int $senderId, int $receiverId): array
    {
        try {
            $updatedCount = $this->messageRepository->markMessagesAsRead($senderId, $receiverId);
            
            return [
                'success' => true,
                'updated_count' => $updatedCount
            ];
        } catch (\Exception $e) {
            Log::error('Failed to mark messages as read: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to mark messages as read',
                'status' => 500
            ];
        }
    }
}
