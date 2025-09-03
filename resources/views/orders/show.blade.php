@extends('layouts.app')

@section('title', 'Order Details - Moonchild Bespoke Accessories')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Order Details</h1>
                <p class="text-gray-600 mt-2">Order #{{ $order->id }}</p>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('orders.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Orders
                </a>
                @if($order->tracking_number)
                    <button onclick="trackOrder('{{ $order->tracking_number }}')" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                        Track Order
                    </button>
                @endif
                @if($order->status === 'pending')
                    <button onclick="cancelOrder({{ $order->id }})" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Cancel Order
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Details -->
        <div class="lg:col-span-2">
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Order Information</h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Order Status</h3>
                            <div class="mt-1">
                                @switch($order->status)
                                    @case('pending')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            Pending
                                        </span>
                                        @break
                                    @case('processing')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            Processing
                                        </span>
                                        @break
                                    @case('shipped')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Shipped
                                        </span>
                                        @break
                                    @case('delivered')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Delivered
                                        </span>
                                        @break
                                    @case('cancelled')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Cancelled
                                        </span>
                                        @break
                                    @default
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                @endswitch
                            </div>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Order Date</h3>
                            <p class="mt-1 text-sm text-gray-900">{{ $order->created_at->format('M d, Y \a\t g:i A') }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Payment Method</h3>
                            <p class="mt-1 text-sm text-gray-900">{{ ucfirst($order->payment_method) }}</p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Total Amount</h3>
                            <p class="mt-1 text-lg font-semibold text-gray-900">₱{{ number_format($order->total_amount, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Progress Timeline -->
            <div class="bg-white shadow rounded-lg mt-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Order Progress</h2>
                </div>
                <div class="p-6">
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
            </div>

            <!-- Order Items -->
            <div class="bg-white shadow rounded-lg mt-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Order Items</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @foreach($order->orderItems as $item)
                            <div class="flex items-center space-x-4 p-4 border border-gray-200 rounded-lg">
                                <div class="flex-shrink-0">
                                    <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded-md">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm font-medium text-gray-900">{{ $item->product->name }}</h3>
                                    <p class="text-sm text-gray-500">{{ $item->product->category }}</p>
                                    <p class="text-sm text-gray-500">Quantity: {{ $item->quantity }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-900">₱{{ number_format($item->price, 2) }}</p>
                                    <p class="text-sm text-gray-500">₱{{ number_format($item->price * $item->quantity, 2) }}</p>

                                    @auth
                                        @if($order->status === 'delivered' && !$item->product->hasUserReviewed(auth()->id()))
                                            <a href="{{ route('products.show', $item->product) }}#reviews" class="inline-flex items-center mt-2 px-3 py-1.5 text-xs font-medium rounded-md text-white bg-pink-600 hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                                                Leave a review
                                            </a>
                                        @endif
                                    @endauth
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Shipping Information -->
        <div class="lg:col-span-1">
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Shipping Information</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Shipping Address</h3>
                            <p class="mt-1 text-sm text-gray-900">
                                {{ $order->shipping_address }}<br>
                                {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip_code }}<br>
                                {{ $order->shipping_country }}
                            </p>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500">Contact Information</h3>
                            <p class="mt-1 text-sm text-gray-900">
                                {{ $order->customer->name }}<br>
                                {{ $order->customer->email }}<br>
                                {{ $order->phone_number }}
                            </p>
                        </div>
                        @if($order->tracking_number)
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Tracking Number</h3>
                                <p class="mt-1 text-sm text-gray-900">{{ $order->tracking_number }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="bg-white shadow rounded-lg mt-6">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Order Summary</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Subtotal</span>
                            <span class="text-gray-900">₱{{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Tax</span>
                            <span class="text-gray-900">₱{{ number_format($order->tax, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Shipping</span>
                            <span class="text-gray-900">₱{{ number_format($order->shipping_fee, 2) }}</span>
                        </div>
                        <div class="border-t border-gray-200 pt-3">
                            <div class="flex justify-between">
                                <span class="text-base font-medium text-gray-900">Total</span>
                                <span class="text-base font-medium text-gray-900">₱{{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Order Progress Timeline Styles */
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
    .progress-step {
        flex: 0 0 100%;
    }
    
    .step-icon {
        width: 35px;
        height: 35px;
    }
}
</style>

<script>
// Track order function
async function trackOrder(trackingNumber) {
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
        window.open(`https://www.jtexpress.com.ph/track?tn=${trackingNumber}`, '_blank');
        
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
}

function cancelOrder(orderId) {
    Swal.fire({
        title: 'Cancel Order',
        text: 'Are you sure you want to cancel this order? This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, cancel order',
        cancelButtonText: 'No, keep order'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/orders/${orderId}/cancel`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Order Cancelled',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while cancelling the order.'
                });
            });
        }
    });
}
</script>
@endsection
