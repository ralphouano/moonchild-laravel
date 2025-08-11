<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customer_id',
        'total_amount',
        'tax_amount',
        'shipping_address',
        'status',
        'payment_method',
        'payment_reference',
        'tracking_number',
        'shipping_fee',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
    ];

    /**
     * Get the customer that owns the order.
     */
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Get the order items for this order.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the formatted total amount.
     */
    public function getFormattedTotalAmountAttribute()
    {
        return '₱' . number_format($this->total_amount, 2);
    }

    /**
     * Get the formatted tax amount.
     */
    public function getFormattedTaxAmountAttribute()
    {
        return '₱' . number_format($this->tax_amount, 2);
    }

    /**
     * Get the formatted shipping fee.
     */
    public function getFormattedShippingFeeAttribute()
    {
        return '₱' . number_format($this->shipping_fee, 2);
    }

    /**
     * Check if order is completed.
     */
    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    /**
     * Check if order is shipping.
     */
    public function isShipping()
    {
        return $this->status === 'shipping';
    }

    /**
     * Check if order is processing.
     */
    public function isProcessing()
    {
        return $this->status === 'processing';
    }
}
