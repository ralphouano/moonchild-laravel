<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'rating',
        'review',
        'title',
        'is_verified_purchase',
        'is_approved',
        'helpful_votes',
    ];

    protected $casts = [
        'is_verified_purchase' => 'boolean',
        'is_approved' => 'boolean',
        'helpful_votes' => 'array',
        'rating' => 'integer',
    ];

    /**
     * Get the product that owns the review.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the user that owns the review.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to get approved reviews only.
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    /**
     * Scope to get verified purchase reviews only.
     */
    public function scopeVerifiedPurchase($query)
    {
        return $query->where('is_verified_purchase', true);
    }

    /**
     * Scope to get reviews by rating.
     */
    public function scopeByRating($query, int $rating)
    {
        return $query->where('rating', $rating);
    }

    /**
     * Get the helpful votes count.
     */
    public function getHelpfulVotesCountAttribute(): int
    {
        return is_array($this->helpful_votes) ? count($this->helpful_votes) : 0;
    }

    /**
     * Check if a user has voted this review as helpful.
     */
    public function isHelpfulByUser(int $userId): bool
    {
        return is_array($this->helpful_votes) && in_array($userId, $this->helpful_votes);
    }

    /**
     * Toggle helpful vote for a user.
     */
    public function toggleHelpfulVote(int $userId): void
    {
        $votes = $this->helpful_votes ?? [];
        
        if (in_array($userId, $votes)) {
            $votes = array_diff($votes, [$userId]);
        } else {
            $votes[] = $userId;
        }
        
        $this->update(['helpful_votes' => array_values($votes)]);
    }
}
