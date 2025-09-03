<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'return_number',
        'type',
        'status',
        'reason',
        'description',
        'refund_amount',
        'refund_method',
        'refund_reference',
        'admin_notes',
        'requested_at',
        'approved_at',
        'processed_at',
        'completed_at',
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'requested_at' => 'datetime',
        'approved_at' => 'datetime',
        'processed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the order that owns the return.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the user that owns the return.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to get returns for a specific user.
     */
    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope to get returns by status.
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to get returns by type.
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Generate a unique return number.
     */
    public static function generateReturnNumber(): string
    {
        do {
            $returnNumber = 'RET-' . strtoupper(uniqid());
        } while (self::where('return_number', $returnNumber)->exists());

        return $returnNumber;
    }

    /**
     * Check if return can be cancelled.
     */
    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'approved']);
    }

    /**
     * Check if return is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Check if return is approved.
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Get status display information.
     */
    public function getStatusInfo(): array
    {
        $statusInfo = [
            'pending' => ['label' => 'Pending Review', 'color' => 'yellow', 'icon' => 'clock'],
            'approved' => ['label' => 'Approved', 'color' => 'green', 'icon' => 'check'],
            'rejected' => ['label' => 'Rejected', 'color' => 'red', 'icon' => 'x'],
            'processing' => ['label' => 'Processing', 'color' => 'blue', 'icon' => 'cog'],
            'completed' => ['label' => 'Completed', 'color' => 'green', 'icon' => 'check-circle'],
            'cancelled' => ['label' => 'Cancelled', 'color' => 'gray', 'icon' => 'x-circle'],
        ];

        return $statusInfo[$this->status] ?? ['label' => 'Unknown', 'color' => 'gray', 'icon' => 'question'];
    }

    /**
     * Get type display information.
     */
    public function getTypeInfo(): array
    {
        $typeInfo = [
            'return' => ['label' => 'Return', 'color' => 'blue', 'icon' => 'arrow-left'],
            'refund' => ['label' => 'Refund', 'color' => 'green', 'icon' => 'dollar-sign'],
            'exchange' => ['label' => 'Exchange', 'color' => 'purple', 'icon' => 'refresh-cw'],
        ];

        return $typeInfo[$this->type] ?? ['label' => 'Unknown', 'color' => 'gray', 'icon' => 'question'];
    }
}
