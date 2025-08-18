<div class="order-details">
    <div class="row">
        <div class="col-md-6">
            <h6 class="fw-bold">Order Information</h6>
            <table class="table table-sm">
                <tr>
                    <td><strong>Order ID:</strong></td>
                    <td>#{{ str_pad($order->id, 8, '0', STR_PAD_LEFT) }}</td>
                </tr>
                <tr>
                    <td><strong>Date:</strong></td>
                    <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                </tr>
                <tr>
                    <td><strong>Status:</strong></td>
                    <td>
                        <span class="badge bg-{{ $order->status === 'pending' ? 'warning' : ($order->status === 'processing' ? 'info' : ($order->status === 'shipping' ? 'primary' : ($order->status === 'completed' ? 'success' : 'danger'))) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td><strong>Payment Method:</strong></td>
                    <td>{{ ucfirst($order->payment_method) }}</td>
                </tr>
                @if($order->payment_reference)
                <tr>
                    <td><strong>Reference:</strong></td>
                    <td>{{ $order->payment_reference }}</td>
                </tr>
                @endif
                @if($order->tracking_number)
                <tr>
                    <td><strong>Tracking:</strong></td>
                    <td>{{ $order->tracking_number }}</td>
                </tr>
                @endif
            </table>
        </div>
        <div class="col-md-6">
            <h6 class="fw-bold">Customer Information</h6>
            <table class="table table-sm">
                <tr>
                    <td><strong>Name:</strong></td>
                    <td>{{ $order->customer->first_name }} {{ $order->customer->last_name }}</td>
                </tr>
                <tr>
                    <td><strong>Email:</strong></td>
                    <td>{{ $order->customer->email }}</td>
                </tr>
                @if($order->customer->phone_number)
                <tr>
                    <td><strong>Phone:</strong></td>
                    <td>{{ $order->customer->phone_number }}</td>
                </tr>
                @endif
            </table>
        </div>
    </div>
    
    <hr>
    
    <h6 class="fw-bold">Order Items</h6>
    <div class="table-responsive">
        <table class="table table-sm">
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
                            @if($item->product->image_path)
                                <img src="{{ $item->product->image_path }}" alt="{{ $item->product->name }}" class="me-2" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                            @endif
                            <div>
                                <strong>{{ $item->product->name }}</strong>
                                <br>
                                <small class="text-muted">{{ $item->product->category }}</small>
                            </div>
                        </div>
                    </td>
                    <td>₱{{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>₱{{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <hr>
    
    <div class="row">
        <div class="col-md-6 offset-md-6">
            <table class="table table-sm">
                <tr>
                    <td><strong>Subtotal:</strong></td>
                    <td class="text-end">₱{{ number_format($order->total_amount - $order->tax_amount - $order->shipping_fee, 2) }}</td>
                </tr>
                <tr>
                    <td><strong>Tax (10%):</strong></td>
                    <td class="text-end">₱{{ number_format($order->tax_amount, 2) }}</td>
                </tr>
                <tr>
                    <td><strong>Shipping:</strong></td>
                    <td class="text-end">₱{{ number_format($order->shipping_fee, 2) }}</td>
                </tr>
                <tr class="table-active">
                    <td><strong>Total:</strong></td>
                    <td class="text-end"><strong>₱{{ number_format($order->total_amount, 2) }}</strong></td>
                </tr>
            </table>
        </div>
    </div>
    
    @if($order->shipping_address)
    <hr>
    
    <h6 class="fw-bold">Shipping Address</h6>
    <div class="shipping-address p-3 bg-light rounded">
        @php
            $address = is_string($order->shipping_address) ? json_decode($order->shipping_address, true) : $order->shipping_address;
        @endphp
        @if(is_array($address))
            <p class="mb-1">
                <strong>{{ $address['first_name'] ?? '' }} {{ $address['last_name'] ?? '' }}</strong>
            </p>
            <p class="mb-1">{{ $address['address'] ?? '' }}</p>
            <p class="mb-1">{{ $address['city'] ?? '' }}, {{ $address['state'] ?? '' }} {{ $address['postal_code'] ?? '' }}</p>
            <p class="mb-0">{{ $address['country'] ?? '' }}</p>
        @else
            <p class="mb-0">{{ $order->shipping_address }}</p>
        @endif
    </div>
    @endif
</div>
