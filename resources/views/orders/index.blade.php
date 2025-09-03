@extends('layouts.app')

@section('title', 'My Orders - Moonchild Bespoke Accessories')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/public.css') }}">
<link rel="stylesheet" href="{{ asset('css/orders.css') }}">
<style>
.orders-container {
    padding: 4rem 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 80vh;
}

.orders-header {
    text-align: center;
    margin-bottom: 3rem;
}

.orders-header h1 {
    font-size: 2.5rem;
    font-weight: 600;
    color: #4b0082;
    margin-bottom: 0.5rem;
}

.orders-header p {
    color: #666;
    font-size: 1.1rem;
}

.order-card {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
    overflow: hidden;
    transition: all 0.3s ease;
}

.order-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.order-header {
    background: linear-gradient(135deg, #f4005e, #b70d76);
    color: white;
    padding: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.order-number {
    font-size: 1.2rem;
    font-weight: 600;
}

.order-date {
    font-size: 0.9rem;
    opacity: 0.9;
}

.order-status {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.status-pending {
    background: rgba(255, 193, 7, 0.2);
    color: #856404;
}

.status-processing {
    background: rgba(0, 123, 255, 0.2);
    color: #004085;
}

.status-shipping {
    background: rgba(40, 167, 69, 0.2);
    color: #155724;
}

.status-completed {
    background: rgba(40, 167, 69, 0.2);
    color: #155724;
}

.status-cancelled {
    background: rgba(220, 53, 69, 0.2);
    color: #721c24;
}

.order-items {
    padding: 1.5rem;
}

.order-item {
    display: flex;
    align-items: center;
    padding: 1rem 0;
    border-bottom: 1px solid #eee;
}

.order-item:last-child {
    border-bottom: none;
}

.item-image {
    width: 80px;
    height: 80px;
    border-radius: 8px;
    overflow: hidden;
    margin-right: 1rem;
    flex-shrink: 0;
}

.item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.item-details {
    flex-grow: 1;
}

.item-name {
    font-size: 1.1rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 0.25rem;
}

.item-category {
    color: #f4005e;
    font-size: 0.8rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 0.25rem;
}

.item-price {
    font-size: 1rem;
    font-weight: 600;
    color: #f4005e;
}

.item-quantity {
    color: #666;
    font-size: 0.9rem;
}

.order-summary {
    background: #f8f9fa;
    padding: 1.5rem;
    border-top: 1px solid #eee;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

.summary-row.total {
    font-size: 1.1rem;
    font-weight: 600;
    color: #f4005e;
    border-top: 2px solid #f4005e;
    padding-top: 0.5rem;
    margin-top: 0.5rem;
}

.order-actions {
    padding: 1rem 1.5rem;
    background: #f8f9fa;
    border-top: 1px solid #eee;
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.btn-action {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-primary {
    background: #f4005e;
    color: #fff;
}

.btn-primary:hover {
    background: #d60050;
    color: #fff;
    transform: translateY(-1px);
}

.btn-secondary {
    background: #6c757d;
    color: #fff;
}

.btn-secondary:hover {
    background: #5a6268;
    color: #fff;
    transform: translateY(-1px);
}

.btn-danger {
    background: #dc3545;
    color: #fff;
}

.btn-danger:hover {
    background: #c82333;
    color: #fff;
    transform: translateY(-1px);
}

.empty-orders {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-orders i {
    font-size: 4rem;
    color: #ccc;
    margin-bottom: 1rem;
}

.empty-orders h3 {
    color: #666;
    margin-bottom: 1rem;
}

.empty-orders p {
    color: #999;
    margin-bottom: 2rem;
}

.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255,255,255,0.8);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.loading-spinner {
    width: 50px;
    height: 50px;
    border: 3px solid #f3f3f3;
    border-top: 3px solid #f4005e;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@media (max-width: 768px) {
    .order-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .order-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .item-image {
        width: 100%;
        height: 200px;
        margin-right: 0;
    }
    
    .order-actions {
        flex-direction: column;
    }
    
    .btn-action {
        width: 100%;
        justify-content: center;
    }
}

/* Order Progress Timeline Styles */
.order-progress {
    padding: 1.5rem;
    background: #f8f9fa;
    border-top: 1px solid #eee;
}

.progress-timeline {
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    max-width: 100%;
    margin: 0 auto;
}

.progress-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 2;
    flex: 1;
}

.step-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #e9ecef;
    border: 3px solid #dee2e6;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.5rem;
    transition: all 0.3s ease;
    color: #6c757d;
}

.progress-step.completed .step-icon {
    background: #f4005e;
    border-color: #f4005e;
    color: white;
    box-shadow: 0 0 0 3px rgba(244, 0, 94, 0.2);
}

.progress-step.active .step-icon {
    background: #f4005e;
    border-color: #f4005e;
    color: white;
    box-shadow: 0 0 0 3px rgba(244, 0, 94, 0.2);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(244, 0, 94, 0.4);
    }
    70% {
        box-shadow: 0 0 0 10px rgba(244, 0, 94, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(244, 0, 94, 0);
    }
}

.step-label {
    font-size: 0.75rem;
    font-weight: 500;
    color: #6c757d;
    text-align: center;
    transition: all 0.3s ease;
}

.progress-step.completed .step-label,
.progress-step.active .step-label {
    color: #f4005e;
    font-weight: 600;
}

.progress-line {
    flex: 1;
    height: 3px;
    background: #dee2e6;
    margin: 0 0.5rem;
    transition: all 0.3s ease;
    position: relative;
    top: -20px;
}

.progress-line.completed {
    background: #f4005e;
}

/* Responsive adjustments for progress timeline */
@media (max-width: 768px) {
    .progress-timeline {
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .progress-step {
        flex: 0 0 calc(50% - 0.5rem);
        margin-bottom: 1rem;
    }
    
    .progress-line {
        display: none;
    }
    
    .step-label {
        font-size: 0.7rem;
    }
}

@media (max-width: 576px) {
    .orders-header h1 {
        font-size: 2rem;
    }
    
    .order-card {
        margin: 1rem;
    }
    
    .progress-step {
        flex: 0 0 100%;
    }
    
    .step-icon {
        width: 35px;
        height: 35px;
    }
}
</style>
@endsection

@section('content')
<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner"></div>
</div>

<div class="orders-container">
    <div class="container">
        <div class="orders-header">
            <h1>My Orders</h1>
            <p>Track your order history and status</p>
        </div>

        <div class="orders-content">
            @if($orders->isEmpty())
                <div class="empty-orders">
                    <i class="fas fa-shopping-bag"></i>
                    <h3>No orders yet</h3>
                    <p>You haven't placed any orders yet. Start shopping to see your orders here.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Start Shopping</a>
                </div>
            @else
                @foreach($orders as $order)
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-number">{{ $order->order_number }}</div>
                                <div class="order-date">{{ $order->created_at->format('M d, Y \a\t g:i A') }}</div>
                            </div>
                            <div class="order-status status-{{ strtolower($order->status) }}">
                                {{ ucfirst($order->status) }}
                            </div>
                        </div>
                        
                        <!-- Order Progress Timeline -->
                        <div class="order-progress">
                            <div class="progress-timeline">
                                <div class="progress-step {{ $order->status !== 'cancelled' ? 'completed' : '' }}">
                                    <div class="step-icon">
                                        <i class="fas fa-shopping-cart"></i>
                                    </div>
                                    <div class="step-label">Ordered</div>
                                </div>
                                <div class="progress-line {{ in_array($order->status, ['processing', 'shipping', 'shipped', 'delivered']) ? 'completed' : '' }}"></div>
                                
                                <div class="progress-step {{ $order->status === 'processing' ? 'active' : (in_array($order->status, ['shipping', 'shipped', 'delivered']) ? 'completed' : '') }}">
                                    <div class="step-icon">
                                        <i class="fas fa-box"></i>
                                    </div>
                                    <div class="step-label">Packed</div>
                                </div>
                                <div class="progress-line {{ in_array($order->status, ['shipping', 'shipped', 'delivered']) ? 'completed' : '' }}"></div>
                                
                                <div class="progress-step {{ in_array($order->status, ['shipping', 'shipped']) ? 'active' : ($order->status === 'delivered' ? 'completed' : '') }}">
                                    <div class="step-icon">
                                        <i class="fas fa-truck"></i>
                                    </div>
                                    <div class="step-label">In Transit</div>
                                </div>
                                <div class="progress-line {{ $order->status === 'delivered' ? 'completed' : '' }}"></div>
                                
                                <div class="progress-step {{ $order->status === 'delivered' ? 'completed' : '' }}">
                                    <div class="step-icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="step-label">Delivered</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="order-items">
                            @foreach($order->orderItems as $item)
                                <div class="order-item">
                                    <div class="item-image">
                                        <img src="{{ asset($item->product->image_path ?? 'assets/images/sample1.jpg') }}" alt="{{ $item->product->name }}">
                                    </div>
                                    <div class="item-details">
                                        <div class="item-name">{{ $item->product->name }}</div>
                                        <div class="item-category">{{ $item->product->category }}</div>
                                        <div class="item-price">₱{{ number_format($item->price, 2) }}</div>
                                        <div class="item-quantity">Quantity: {{ $item->quantity }}</div>

                                        @auth
                                            @if(in_array(strtolower($order->status), ['completed','delivered']) && !$item->product->hasUserReviewed(auth()->id()))
                                                <a href="{{ route('products.show', $item->product) }}#reviews" class="btn-action btn-secondary mt-2">
                                                    <i class="fas fa-star"></i>
                                                    Leave Review
                                                </a>
                                            @endif
                                        @endauth
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="order-summary">
                            <div class="summary-row">
                                <span>Subtotal</span>
                                <span>₱{{ number_format($order->total_amount - $order->tax_amount - $order->shipping_fee, 2) }}</span>
                            </div>
                            <div class="summary-row">
                                <span>Tax (10%)</span>
                                <span>₱{{ number_format($order->tax_amount, 2) }}</span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping</span>
                                <span>₱{{ number_format($order->shipping_fee, 2) }}</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total</span>
                                <span>₱{{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                        
                        <div class="order-actions">
                            <a href="{{ route('orders.show', $order) }}" class="btn-action btn-primary">
                                <i class="fas fa-eye"></i>
                                View Details
                            </a>
                            
                            @if($order->tracking_number)
                                <button class="btn-action btn-info" onclick="trackOrder('{{ $order->tracking_number }}')">
                                    <i class="fas fa-truck"></i>
                                    Track Order
                                </button>
                            @endif
                            
                            @if($order->status === 'pending')
                                <button class="btn-action btn-danger" onclick="cancelOrder({{ $order->id }})">
                                    <i class="fas fa-times"></i>
                                    Cancel Order
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Track order function
    window.trackOrder = async function(trackingNumber) {
        try {
            // Copy tracking number to clipboard
            await navigator.clipboard.writeText(trackingNumber);
            
            // Show success message
            await Swal.fire({
                title: 'Tracking Number Copied!',
                text: `Tracking number "${trackingNumber}" has been copied to clipboard. Redirecting to J&T Express tracking...`,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
            
            // Redirect to J&T Express tracking website
            window.open(`https://www.jtexpress.ph/track-and-trace`, '_blank');
            
        } catch (error) {
            // Fallback if clipboard API fails
            Swal.fire({
                title: 'Track Order',
                html: `
                    <p>Tracking Number: <strong>${trackingNumber}</strong></p>
                    <p>Click the button below to open J&T Express tracking:</p>
                    <button onclick="window.open('https://www.jtexpress.com.ph/track?tn=${trackingNumber}', '_blank')" class="btn btn-primary">
                        Open J&T Tracking
                    </button>
                `,
                icon: 'info',
                showConfirmButton: false,
                showCloseButton: true
            });
        }
    };
    
    // Cancel order function
    window.cancelOrder = async function(orderId) {
        const resultSwal = await Swal.fire({
            title: 'Cancel Order',
            text: 'Are you sure you want to cancel this order? This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, cancel it!',
            cancelButtonText: 'No, keep it'
        });
        
        if (resultSwal.isConfirmed) {
            showLoading();
            try {
                const response = await fetch(`/orders/${orderId}/cancel`, {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                const result = await response.json();
                
                if (result.status === 'success') {
                    Swal.fire('Success', result.message, 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', result.message || 'Failed to cancel order', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'An error occurred while cancelling the order', 'error');
            } finally {
                hideLoading();
            }
        }
    };
    
    // Loading state management
    function showLoading() {
        document.getElementById('loadingOverlay').style.display = 'flex';
    }
    
    function hideLoading() {
        document.getElementById('loadingOverlay').style.display = 'none';
    }
});
</script>
@endsection
