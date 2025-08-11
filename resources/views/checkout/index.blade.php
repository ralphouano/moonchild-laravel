@extends('layouts.app')

@section('title', 'Checkout - Moonchild Bespoke Accessories')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/public.css') }}">
<link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
<style>
.checkout-container {
    min-height: 100vh;
    background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%);
    padding: 2rem 0;
}

.checkout-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 0;
    margin-bottom: 2rem;
    border-bottom: 1px solid #e0e0e0;
}

.back-to-cart {
    display: flex;
    align-items: center;
    text-decoration: none;
    color: #666;
    font-weight: 500;
    transition: color 0.3s;
}

.back-to-cart:hover {
    color: #f4005e;
}

.checkout-logo {
    height: 48px;
    object-fit: contain;
}

.checkout-progress {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 2.2rem;
    gap: 0.7rem;
}

.checkout-step {
    display: flex;
    align-items: center;
    font-weight: 600;
    color: #bbb;
    font-size: 1.05rem;
    position: relative;
}

.checkout-step.active {
    color: #f4005e;
}

.checkout-step .step-circle {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #f7e9f3;
    color: #f4005e;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    margin-right: 0.5rem;
    border: 2px solid #f4005e;
}

.checkout-step:not(:last-child)::after {
    content: '';
    display: block;
    width: 36px;
    height: 3px;
    background: linear-gradient(90deg, #f4005e 60%, #f7e9f3 100%);
    position: absolute;
    right: -40px;
    top: 50%;
    transform: translateY(-50%);
    border-radius: 2px;
}

.important-note-box {
    border: 1.5px solid #e0b3d7;
    background: #faf7fb;
    color: #4b0082;
    border-radius: 10px;
    padding: 1.5rem;
    margin-bottom: 2rem;
}

.section-card {
    background: #fff;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 1.5rem;
}

.form-section h2 {
    color: #4b0082;
    font-weight: 600;
    margin-bottom: 1.5rem;
}

.floating-label-group {
    position: relative;
    margin-bottom: 1.5rem;
}

.floating-label-group input,
.floating-label-group select {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 3rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s;
}

.floating-label-group input:focus,
.floating-label-group select:focus {
    outline: none;
    border-color: #f4005e;
    box-shadow: 0 0 0 3px rgba(244, 0, 94, 0.1);
}

.floating-label-group label {
    position: absolute;
    left: 3rem;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
    transition: all 0.3s;
    pointer-events: none;
}

.floating-label-group input:focus + label,
.floating-label-group input:not(:placeholder-shown) + label,
.floating-label-group select:focus + label,
.floating-label-group select:not([value=""]) + label {
    top: 0;
    left: 1rem;
    font-size: 0.8rem;
    color: #f4005e;
    background: #fff;
    padding: 0 0.5rem;
}

.input-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
}

.payment-methods {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
}

.payment-method {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s;
    background: #fff;
}

.payment-method:hover {
    border-color: #f4005e;
}

.payment-method input[type="radio"] {
    display: none;
}

.radio-custom {
    width: 20px;
    height: 20px;
    border: 2px solid #ddd;
    border-radius: 50%;
    position: relative;
    transition: all 0.3s;
}

.payment-method input[type="radio"]:checked + .radio-custom {
    border-color: #f4005e;
    background: #f4005e;
}

.payment-method input[type="radio"]:checked + .radio-custom::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 8px;
    height: 8px;
    background: #fff;
    border-radius: 50%;
}

.payment-note-box {
    border: 1.5px solid #e0b3d7;
    background: #faf7fb;
    color: #4b0082;
    border-radius: 10px;
    padding: 1.2rem;
    margin-bottom: 1rem;
}

.place-order-btn {
    background: #f4005e;
    color: #fff;
    border: none;
    border-radius: 25px;
    padding: 1rem 2rem;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    width: 100%;
}

.place-order-btn:hover {
    background: #d60050;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(244, 0, 94, 0.3);
}

.place-order-btn:disabled {
    background: #ccc;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.order-summary {
    background: #fff;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    position: sticky;
    top: 30px;
}

.summary-items {
    margin-bottom: 1.5rem;
}

.summary-item {
    display: flex;
    align-items: center;
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #eee;
}

.summary-item:last-child {
    border-bottom: none;
}

.summary-item img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
    margin-right: 1rem;
}

.item-details {
    flex-grow: 1;
}

.item-details h4 {
    font-size: 1rem;
    margin-bottom: 0.25rem;
    color: #333;
}

.item-details .text-muted {
    font-size: 0.95em;
    color: #666;
}

.summary-totals {
    border-top: 1px solid #eee;
    padding-top: 1rem;
}

.summary-line {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

.summary-total {
    display: flex;
    justify-content: space-between;
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 2px solid #f4005e;
    font-weight: 600;
    font-size: 1.1rem;
    color: #f4005e;
}

@media (max-width: 768px) {
    .checkout-progress {
        gap: 0.2rem;
    }
    
    .checkout-step .step-circle {
        width: 22px;
        height: 22px;
        font-size: 0.95rem;
    }
    
    .checkout-step:not(:last-child)::after {
        width: 18px;
        right: -22px;
    }
    
    .payment-methods {
        flex-direction: column;
    }
    
    .order-summary {
        position: static;
        margin-top: 2rem;
    }
}
</style>
@endsection

@section('content')
<div class="checkout-container">
    <div class="container">
        <div class="checkout-header">
            <a href="{{ route('cart.index') }}" class="back-to-cart">
                <i class="fas fa-arrow-left me-2"></i>
                Back to Cart
            </a>
            <img src="{{ asset('assets/images/bl-moonchild-logo.png') }}" alt="Moonchild Logo" class="checkout-logo">
        </div>

        <!-- Progress Bar -->
        <div class="checkout-progress">
            <div class="checkout-step active">
                <span class="step-circle">1</span>Info
            </div>
            <div class="checkout-step active">
                <span class="step-circle">2</span>Shipping
            </div>
            <div class="checkout-step active">
                <span class="step-circle">3</span>Payment
            </div>
            <div class="checkout-step">
                <span class="step-circle">4</span>Review
            </div>
        </div>

        @if($cartItems->isEmpty())
            <div class="alert alert-warning text-center my-5">
                <i class="fas fa-shopping-cart fa-2x mb-3"></i>
                <h3>Your cart is empty</h3>
                <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">Continue Shopping</a>
            </div>
        @else
            <div class="row g-4 checkout-main">
                <div class="col-12 mb-4">
                    <div class="important-note-box">
                        <div class="fw-semibold mb-2" style="font-size: 1.1rem; letter-spacing: 0.5px;">IMPORTANT NOTE</div>
                        <div style="font-size: 1rem; line-height: 1.7; text-align: left;">
                            No COD/No COP. Full payment policy for both preorders & onhand items.<br><br>
                            1. Strictly no reservation. First to pay, gets the item<br>
                            2. Strictly no rush shipping for preorder items.<br>
                            3. Preorder only if you are "willing to wait". No refund for preorder items.<br><br>
                            Shipping a day after payment has been verified. Provided, it falls on the following shipping schedule:
                            <ul style="margin: 0.5em 0 0 1.2em; padding: 0; list-style: disc;">
                                <li>Tuesday</li>
                                <li>Thursday</li>
                                <li>Saturday</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-7">
                    <form id="checkoutForm" action="{{ route('checkout.store') }}" method="POST">
                        @csrf
                        <div class="checkout-form">
                            <!-- Contact Information Card -->
                            <div class="section-card">
                                <div class="form-section">
                                    <h2><i class="fas fa-user me-2"></i>Contact Information</h2>
                                    <div class="form-group floating-label-group">
                                        <input type="email" id="email" name="email" class="form-control" placeholder=" " value="{{ auth()->user()->email }}" required>
                                        <label for="email">Email Address</label>
                                        <span class="input-icon"><i class="fas fa-envelope"></i></span>
                                    </div>
                                    <div class="form-group floating-label-group">
                                        <input type="tel" id="phone" name="phone" class="form-control" placeholder=" " value="{{ auth()->user()->phone_number ?? '' }}" required>
                                        <label for="phone">Phone Number</label>
                                        <span class="input-icon"><i class="fas fa-phone"></i></span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Shipping Address Card -->
                            <div class="section-card">
                                <div class="form-section">
                                    <h2><i class="fas fa-shipping-fast me-2"></i>Shipping Address</h2>
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <div class="form-group floating-label-group">
                                                <input type="text" id="firstName" name="first_name" class="form-control" placeholder=" " value="{{ auth()->user()->first_name }}" required>
                                                <label for="firstName">First Name</label>
                                                <span class="input-icon"><i class="fas fa-user"></i></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group floating-label-group">
                                                <input type="text" id="lastName" name="last_name" class="form-control" placeholder=" " value="{{ auth()->user()->last_name }}" required>
                                                <label for="lastName">Last Name</label>
                                                <span class="input-icon"><i class="fas fa-user"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group floating-label-group">
                                        <input type="text" id="address" name="address" class="form-control" placeholder=" " value="{{ auth()->user()->address ?? '' }}" required>
                                        <label for="address">Address</label>
                                        <span class="input-icon"><i class="fas fa-map-marker-alt"></i></span>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <div class="form-group floating-label-group">
                                                <input type="text" id="city" name="city" class="form-control" placeholder=" " value="{{ auth()->user()->city ?? '' }}" required>
                                                <label for="city">City</label>
                                                <span class="input-icon"><i class="fas fa-city"></i></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group floating-label-group">
                                                <input type="text" id="postalCode" name="postal_code" class="form-control" placeholder=" " value="{{ auth()->user()->postal_code ?? '' }}" required>
                                                <label for="postalCode">Postal Code</label>
                                                <span class="input-icon"><i class="fas fa-code"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group floating-label-group">
                                        <select id="country" name="country" class="form-select" required>
                                            <option value="" disabled {{ empty(auth()->user()->country) ? 'selected' : '' }}>Select Country</option>
                                            <option value="PH" {{ (auth()->user()->country ?? '') === 'PH' ? 'selected' : '' }}>Philippines</option>
                                            <option value="SG" {{ (auth()->user()->country ?? '') === 'SG' ? 'selected' : '' }}>Singapore</option>
                                            <option value="MY" {{ (auth()->user()->country ?? '') === 'MY' ? 'selected' : '' }}>Malaysia</option>
                                            <option value="ID" {{ (auth()->user()->country ?? '') === 'ID' ? 'selected' : '' }}>Indonesia</option>
                                            <option value="TH" {{ (auth()->user()->country ?? '') === 'TH' ? 'selected' : '' }}>Thailand</option>
                                        </select>
                                        <label for="country">Country</label>
                                        <span class="input-icon"><i class="fas fa-globe"></i></span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Payment Method Card -->
                            <div class="section-card">
                                <div class="form-section">
                                    <h2><i class="fas fa-credit-card me-2"></i>Payment Method</h2>
                                    <div class="payment-methods">
                                        <label class="payment-method">
                                            <input type="radio" name="payment_method" value="bank" checked>
                                            <span class="radio-custom"></span>
                                            <i class="fas fa-university"></i>
                                            Bank Transfer
                                        </label>
                                        <label class="payment-method">
                                            <input type="radio" name="payment_method" value="gcash">
                                            <span class="radio-custom"></span>
                                            <i class="fas fa-mobile-alt"></i>
                                            GCash
                                        </label>
                                    </div>
                                    <div id="payment-note-bank" class="payment-note-box" style="display: block;">
                                        <div class="fw-semibold mb-1" style="font-size: 1.1rem;">Bank Transfer</div>
                                        <div style="font-size: 1rem; line-height: 1.6;">
                                            Please send the required amount to the following bank account to complete your transaction:<br>
                                            <span style="display: inline-block; min-width: 120px;">Account Name:</span> Arturo Surongon<br>
                                            <span style="display: inline-block; min-width: 120px;">Account Number:</span> 1234-5678-9012-3456   
                                        </div>
                                    </div>
                                    <div id="payment-note-gcash" class="payment-note-box" style="display: none;">
                                        <div class="fw-semibold mb-1" style="font-size: 1.1rem;">GCash Payment</div>
                                        <div style="font-size: 1rem; line-height: 1.6;">
                                            Please send the required amount to the following <b>GCash</b> account to complete your transaction:<br>
                                            <span style="display: inline-block; min-width: 120px;">Account Name:</span> ED*A E.<br>
                                            <span style="display: inline-block; min-width: 120px;">Account Number:</span> 09124567895
                                        </div>
                                    </div>
                                    <div class="form-group floating-label-group">
                                        <input type="text" id="referenceNumber" name="reference_number" class="form-control" placeholder=" " required>
                                        <label for="referenceNumber">Reference Number <span style="color:#f4005e;cursor:pointer;" class="input-tooltip" title="Find this in your payment confirmation or SMS."><i class="fas fa-info-circle"></i></span></label>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" class="place-order-btn" {{ $cartItems->isEmpty() ? 'disabled' : '' }}>
                                Place Order
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="col-lg-5">
                    <div class="order-summary">
                        <h2 class="h5 mb-4">Order Summary</h2>
                        <div class="summary-items">
                            @foreach($cartItems as $item)
                                <div class="summary-item">
                                    <img src="{{ asset($item->product->image_path ?? 'assets/images/sample1.jpg') }}" alt="{{ $item->product->name }}" class="rounded">
                                    <div class="item-details">
                                        <h4>{{ $item->product->name }}</h4>
                                        <div class="text-muted">Quantity: {{ $item->quantity }}</div>
                                    </div>
                                    <span class="fw-semibold">₱{{ number_format($item->product->price * $item->quantity, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="summary-totals">
                            <div class="summary-line">
                                <span>Subtotal</span>
                                <span>₱{{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="summary-line">
                                <span>Shipping</span>
                                <span>₱{{ number_format($shipping_fee, 2) }}</span>
                            </div>
                            <div class="summary-line">
                                <span>Tax (10%)</span>
                                <span>₱{{ number_format($tax, 2) }}</span>
                            </div>
                            <div class="summary-total">
                                <span>Total</span>
                                <span>₱{{ number_format($total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    const paymentNoteBank = document.getElementById('payment-note-bank');
    const paymentNoteGcash = document.getElementById('payment-note-gcash');
    const referenceNumber = document.getElementById('referenceNumber');
    
    // Payment method selection UI
    function updatePaymentUI() {
        document.querySelectorAll('.payment-method').forEach(label => label.classList.remove('selected'));
        const checked = document.querySelector('input[name="payment_method"]:checked');
        if (checked) checked.closest('.payment-method').classList.add('selected');
        paymentNoteBank.style.display = checked.value === 'bank' ? 'block' : 'none';
        paymentNoteGcash.style.display = checked.value === 'gcash' ? 'block' : 'none';
        referenceNumber.placeholder = checked.value === 'bank' ? 'Bank transfer reference number' : 'GCash reference number';
    }
    
    paymentMethods.forEach(method => {
        method.addEventListener('change', updatePaymentUI);
    });
    updatePaymentUI();
    
    // Floating label for reference number
    referenceNumber.addEventListener('input', function() {
        if (this.value.trim()) {
            this.classList.add('has-value');
        } else {
            this.classList.remove('has-value');
        }
    });
    
    // Tooltip for reference number
    document.querySelectorAll('.input-tooltip').forEach(icon => {
        icon.addEventListener('mouseenter', function() {
            const tip = document.createElement('div');
            tip.className = 'tooltip-custom';
            tip.textContent = 'Find this in your payment confirmation or SMS.';
            tip.style.position = 'absolute';
            tip.style.top = '2.2rem';
            tip.style.right = '0';
            tip.style.background = '#fff';
            tip.style.border = '1px solid #ece6f3';
            tip.style.padding = '0.4rem 0.7rem';
            tip.style.borderRadius = '7px';
            tip.style.fontSize = '0.95rem';
            tip.style.boxShadow = '0 2px 8px rgba(44,0,60,0.08)';
            this.parentNode.appendChild(tip);
        });
        icon.addEventListener('mouseleave', function() {
            const tip = this.parentNode.querySelector('.tooltip-custom');
            if (tip) tip.remove();
        });
    });
    
    // AJAX checkout form submission
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(checkoutForm);
            fetch(checkoutForm.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        title: 'Order Placed!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonColor: '#f4005e'
                    }).then(() => {
                        window.location.href = '{{ route("orders.index") }}';
                    });
                } else {
                    Swal.fire('Error', data.message || 'Something went wrong.', 'error');
                }
            })
            .catch(() => {
                Swal.fire('Error', 'Could not place order. Please try again.', 'error');
            });
        });
    }
});
</script>
@endsection
