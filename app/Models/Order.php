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
        'carrier',
        'shipped_at',
        'delivered_at',
        'tracking_notes',
        'tracking_history',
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
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'tracking_history' => 'array',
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

    /**
     * Get the tracking entries for this order.
     */
    public function trackingEntries()
    {
        return $this->hasMany(OrderTracking::class);
    }

    /**
     * Get the latest tracking entry.
     */
    public function latestTracking()
    {
        return $this->hasOne(OrderTracking::class)->latest('tracked_at');
    }

    /**
     * Add a tracking entry to the order.
     */
    public function addTrackingEntry(string $status, string $description = null, string $location = null, array $metadata = []): OrderTracking
    {
        $trackingEntry = $this->trackingEntries()->create([
            'status' => $status,
            'description' => $description,
            'location' => $location,
            'tracked_at' => now(),
            'metadata' => $metadata,
        ]);

        // Update order status if needed
        $this->updateStatusFromTracking($status);

        return $trackingEntry;
    }

    /**
     * Update order status based on tracking status.
     */
    private function updateStatusFromTracking(string $trackingStatus): void
    {
        $statusMapping = [
            'order_placed' => 'pending',
            'payment_confirmed' => 'processing',
            'processing' => 'processing',
            'shipped' => 'shipping',
            'in_transit' => 'shipping',
            'out_for_delivery' => 'shipping',
            'delivered' => 'completed',
            'cancelled' => 'cancelled',
        ];

        if (isset($statusMapping[$trackingStatus])) {
            $this->update(['status' => $statusMapping[$trackingStatus]]);
        }
    }

    /**
     * Get tracking status display information.
     */
    public function getTrackingStatusInfo(): array
    {
        $statusInfo = [
            'pending' => ['label' => 'Order Placed', 'color' => 'gray', 'icon' => 'clock'],
            'processing' => ['label' => 'Processing', 'color' => 'blue', 'icon' => 'cog'],
            'shipping' => ['label' => 'Shipped', 'color' => 'yellow', 'icon' => 'truck'],
            'completed' => ['label' => 'Delivered', 'color' => 'green', 'icon' => 'check'],
            'cancelled' => ['label' => 'Cancelled', 'color' => 'red', 'icon' => 'x'],
        ];

        return $statusInfo[$this->status] ?? ['label' => 'Unknown', 'color' => 'gray', 'icon' => 'question'];
    }

    /**
     * Check if order can be tracked.
     */
    public function canBeTracked(): bool
    {
        return !empty($this->tracking_number) && in_array($this->status, ['processing', 'shipping', 'completed']);
    }

    /**
     * Get the returns for this order.
     */
    public function returns()
    {
        return $this->hasMany(ProductReturn::class);
    }

    /**
     * Check if order can be returned.
     */
    public function canBeReturned(): bool
    {
        // Can return within 30 days of delivery
        if ($this->status !== 'completed' || !$this->delivered_at) {
            return false;
        }

        $returnDeadline = $this->delivered_at->addDays(30);
        return now()->lte($returnDeadline);
    }

    /**
     * Check if order has active returns.
     */
    public function hasActiveReturns(): bool
    {
        return $this->returns()->whereIn('status', ['pending', 'approved', 'processing'])->exists();
    }
}
