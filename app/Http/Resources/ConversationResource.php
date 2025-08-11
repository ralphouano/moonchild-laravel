<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'sender_id' => $this->resource['sender_id'],
            'sender_name' => $this->resource['sender_name'],
            'sender_email' => $this->resource['sender_email'] ?? null,
            'last_message' => $this->resource['last_message'],
            'last_message_time' => $this->resource['last_message_time'],
            'unread_count' => $this->resource['unread_count'],
            'has_attachment' => $this->resource['has_attachment'],
        ];
    }
}