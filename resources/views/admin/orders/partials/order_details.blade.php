<div class="order-details">
    <div class="row">
        <div class="col-md-6">
            <h5 class="mb-3">Customer Information</h5>
            <div class="customer-info">
                <p><strong>Name:</strong> {{ $order->customer->first_name }} {{ $order->customer->last_name }}</p>
                <p><strong>Email:</strong> {{ $order->customer->email }}</p>
                <p><strong>Phone:</strong> {{ $order->customer->phone_number ?? 'N/A' }}</p>
                <p><strong>Address:</strong> {{ $order->customer->address ?? 'N/A' }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <h5 class="mb-3">Order Information</h5>
            <div class="order-info">
                <p><strong>Order ID:</strong> #ORD-{{ str_pad($order->id, 8, '0', STR_PAD_LEFT) }}</p>
                <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y g:i A') }}</p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-{{ $order->status === 'pending' ? 'warning' : ($order->status === 'processing' ? 'info' : ($order->status === 'shipping' ? 'primary' : ($order->status === 'completed' ? 'success' : 'danger'))) }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </p>
                <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method ?? 'N/A') }}</p>
                @if($order->tracking_number)
                    <p><strong>Tracking Number:</strong> {{ $order->tracking_number }}</p>
                @endif
            </div>
        </div>
    </div>
    
    <hr>
    
    <h5 class="mb-3">Order Items</h5>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset($item->product->image_path ?? 'assets/images/placeholder.jpg') }}" 
                                     alt="{{ $item->product->name }}" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; margin-right: 10px;">
                                <div>
                                    <strong>{{ $item->product->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $item->product->category }}</small>
                                </div>
                            </div>
                        </td>
                        <td>₱{{ number_format($item->price, 2) }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>₱{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <hr>
    
    <div class="row">
        <div class="col-md-6 offset-md-6">
            <div class="order-summary">
                <h5 class="mb-3">Order Summary</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span>₱{{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Tax:</span>
                    <span>₱{{ number_format($order->tax_amount, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Shipping Fee:</span>
                    <span>₱{{ number_format($order->shipping_fee, 2) }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total:</span>
                    <span>₱{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
    
    @if($order->status === 'pending')
        <hr>
        <div class="order-actions mt-3">
            <h5 class="mb-3">Order Actions</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-success btn-approve-order" data-order-id="{{ $order->id }}">
                    <i class="fas fa-check"></i> Approve Order
                </button>
                <button class="btn btn-danger btn-decline-order" data-order-id="{{ $order->id }}">
                    <i class="fas fa-times"></i> Decline Order
                </button>
            </div>
        </div>
    @endif
    
    @if($order->status === 'processing')
        <hr>
        <div class="order-actions mt-3">
            <h5 class="mb-3">Order Actions</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-primary btn-ship-order" data-order-id="{{ $order->id }}">
                    <i class="fas fa-truck"></i> Ship Order
                </button>
            </div>
        </div>
    @endif
    
    @if($order->status === 'shipping')
        <hr>
        <div class="order-actions mt-3">
            <h5 class="mb-3">Order Actions</h5>
            <div class="d-flex gap-2">
                <button class="btn btn-success btn-deliver-order" data-order-id="{{ $order->id }}">
                    <i class="fas fa-truck-check"></i> Mark as Delivered
                </button>
            </div>
        </div>
    @endif
</div>

<style>
.order-details {
    padding: 1rem;
}

.customer-info p,
.order-info p {
    margin-bottom: 0.5rem;
}

.order-summary {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
}

.order-actions {
    background: #f8f9fa;
    padding: 1rem;
    border-radius: 8px;
}
</style>
