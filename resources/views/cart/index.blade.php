@extends('layouts.app')

@section('title', 'Shopping Cart - Moonchild Bespoke Accessories')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/public.css') }}">
<link rel="stylesheet" href="{{ asset('css/cart.css') }}">
<style>
/* Enhanced Cart Styles */
.cart-container {
    padding: 4rem 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 80vh;
}

.cart-header {
    text-align: center;
    margin-bottom: 3rem;
}

.cart-header h1 {
    font-size: 2.5rem;
    font-weight: 600;
    color: #4b0082;
    margin-bottom: 0.5rem;
}

.cart-header p {
    color: #666;
    font-size: 1.1rem;
}

.cart-content {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    overflow: hidden;
}

.cart-items {
    padding: 2rem;
}

.cart-item {
    display: grid;
    grid-template-columns: 120px 1fr auto auto;
    gap: 1.5rem;
    align-items: center;
    padding: 1.5rem;
    border: 1px solid #e9ecef;
    border-radius: 15px;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
    position: relative;
}

.cart-item:hover {
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.item-image {
    width: 120px;
    height: 120px;
    border-radius: 10px;
    overflow: hidden;
    flex-shrink: 0;
}

.item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.item-details {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.item-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #4b0082;
    margin: 0;
}

.item-category {
    color: #f4005e;
    font-size: 0.9rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin: 0;
}

.item-price {
    font-size: 1.1rem;
    font-weight: 600;
    color: #f4005e;
    margin: 0;
}

.item-quantity {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: #f8f9fa;
    padding: 0.5rem;
    border-radius: 25px;
    width: fit-content;
}

.qty-btn {
    width: 35px;
    height: 35px;
    border: none;
    background: #f4005e;
    color: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.qty-btn:hover {
    background: #d60050;
    transform: scale(1.1);
}

.qty-btn:disabled {
    background: #ccc;
    cursor: not-allowed;
    transform: none;
}

.qty-input {
    width: 50px;
    text-align: center;
    border: none;
    background: transparent;
    font-size: 1rem;
    font-weight: 600;
    color: #4b0082;
}

.qty-input:focus {
    outline: none;
}

.remove-item {
    background: none;
    border: none;
    color: #dc3545;
    cursor: pointer;
    padding: 0.5rem;
    border-radius: 50%;
    transition: all 0.3s ease;
    font-size: 1.1rem;
}

.remove-item:hover {
    background: #dc3545;
    color: #fff;
    transform: scale(1.1);
}

.cart-summary {
    background: #f8f9fa;
    padding: 2rem;
    border-left: 1px solid #e9ecef;
}

.cart-summary h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #4b0082;
    margin-bottom: 1.5rem;
    text-align: center;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.8rem 0;
    border-bottom: 1px solid #e9ecef;
    font-size: 1rem;
}

.summary-item:last-child {
    border-bottom: none;
}

.summary-item.total {
    font-size: 1.2rem;
    font-weight: 600;
    color: #f4005e;
    border-top: 2px solid #f4005e;
    margin-top: 1rem;
    padding-top: 1rem;
}

.btn-checkout {
    width: 100%;
    padding: 1rem 2rem;
    background: #f4005e;
    color: #fff;
    border: none;
    border-radius: 25px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-top: 1.5rem;
}

.btn-checkout:hover {
    background: #d60050;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(244, 0, 94, 0.3);
}

.btn-checkout:disabled {
    background: #ccc;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.empty-cart {
    text-align: center;
    padding: 4rem 2rem;
}

.empty-cart i {
    font-size: 4rem;
    color: #ccc;
    margin-bottom: 1rem;
}

.empty-cart h3 {
    color: #666;
    margin-bottom: 1rem;
}

.empty-cart p {
    color: #999;
    margin-bottom: 2rem;
}

.cart-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
    flex-wrap: wrap;
}

.btn-secondary {
    padding: 0.8rem 1.5rem;
    background: #6c757d;
    color: #fff;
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

.btn-secondary:hover {
    background: #5a6268;
    color: #fff;
    transform: translateY(-1px);
}

.stock-warning {
    background: rgba(255, 193, 7, 0.1);
    border: 1px solid #ffc107;
    color: #856404;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.9rem;
    margin-top: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.stock-warning i {
    color: #ffc107;
}

/* Loading States */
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

/* Success Animation */
@keyframes successPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

.success-animation {
    animation: successPulse 0.5s ease;
}

/* Responsive Design */
@media (max-width: 768px) {
    .cart-item {
        grid-template-columns: 1fr;
        gap: 1rem;
        text-align: center;
    }

    .item-image {
        width: 100%;
        height: 200px;
    }

    .item-quantity {
        justify-content: center;
    }

    .cart-summary {
        border-left: none;
        border-top: 1px solid #e9ecef;
    }
}

@media (max-width: 576px) {
    .cart-header h1 {
        font-size: 2rem;
    }

    .cart-items {
        padding: 1rem;
    }

    .cart-summary {
        padding: 1.5rem;
    }
}
</style>
@endsection

@section('content')
<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner"></div>
</div>

<div class="cart-container">
    <div class="container">
        <div class="cart-header">
            <h1>Shopping Cart</h1>
            <p><span id="cart-item-count">{{ $cartItems->count() }}</span> item(s) in your cart</p>
        </div>

        <div class="cart-content">
            @if(isset($auth_required) && $auth_required)
                <div class="auth-required-message text-center py-5">
                    <i class="fas fa-lock fa-3x mb-3 text-muted"></i>
                    <h3>Please login to view your cart</h3>
                    <p>You need to be logged in to access your shopping cart.</p>
                    <button class="btn btn-primary mt-3" id="showLoginModalBtn">Login or Create Account</button>
                </div>
            @else
                <div class="row">
                    <div class="col-lg-8">
                        <div class="cart-items">
                            @if($cartItems->isEmpty())
                                <div class="empty-cart">
                                    <i class="fas fa-shopping-cart"></i>
                                    <h3>Your cart is empty</h3>
                                    <p>Looks like you haven't added any items to your cart yet.</p>
                                    <a href="{{ route('products.index') }}" class="btn btn-primary">Continue Shopping</a>
                                </div>
                            @else
                                @foreach($cartItems as $item)
                                    <div class="cart-item" data-item-id="{{ $item->id }}" data-price-per-unit="{{ $item->product->price }}">
                                        <div class="item-image">
                                            <img src="{{ asset($item->product->image_path ?? 'assets/images/sample1.jpg') }}" alt="{{ $item->product->name }}">
                                        </div>
                                        <div class="item-details">
                                            <h3 class="item-title">{{ $item->product->name }}</h3>
                                            <p class="item-category">{{ $item->product->category }}</p>
                                            <p class="item-price">₱{{ number_format($item->product->price, 2) }} each</p>
                                            
                                            @if($item->product->stock < 5 && $item->product->stock > 0)
                                                <div class="stock-warning">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                    <span>Low stock: Only {{ $item->product->stock }} left</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="item-quantity">
                                            <button class="qty-btn minus" {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" class="qty-input" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" readonly onkeydown="return false;" onwheel="return false;">
                                            <button class="qty-btn plus" {{ $item->quantity >= $item->product->stock ? 'disabled' : '' }}>
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                        <div class="item-price">
                                            <p>₱<span class="price">{{ number_format($item->product->price * $item->quantity, 2) }}</span></p>
                                            <button class="remove-item" title="Remove item">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="cart-summary">
                            <h3>Order Summary</h3>
                            <div class="summary-item">
                                <span>Subtotal ({{ $cartItems->count() }} items)</span>
                                <span id="summary-subtotal">₱{{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="summary-item">
                                <span>Tax (10%)</span>
                                <span id="summary-tax">₱{{ number_format($tax, 2) }}</span>
                            </div>
                            <div class="summary-item">
                                <span>Shipping</span>
                                <span id="summary-shipping">₱{{ number_format($shipping_fee, 2) }}</span>
                            </div>
                            <div class="summary-item total">
                                <span>Total</span>
                                <span id="summary-total">₱{{ number_format($total, 2) }}</span>
                            </div>
                            
                            <button class="btn-checkout" {{ $cartItems->isEmpty() ? 'disabled' : '' }}>
                                <i class="fas fa-credit-card"></i>
                                Proceed to Checkout
                            </button>
                            
                            <div class="cart-actions">
                                <a href="{{ route('products.index') }}" class="btn-secondary">
                                    <i class="fas fa-arrow-left"></i>
                                    Continue Shopping
                                </a>
                                <button class="btn-secondary" onclick="clearCart()">
                                    <i class="fas fa-trash"></i>
                                    Clear Cart
                                </button>
                            </div>
                        </div>
                    </div>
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
    // Event delegation for cart item quantity controls
    const cartItemsContainer = document.querySelector('.cart-items');
    const cartSummary = document.querySelector('.cart-summary');
    const cartItemCount = document.getElementById('cart-item-count');
    const summarySubtotal = document.getElementById('summary-subtotal');
    const summaryTax = document.getElementById('summary-tax');
    const summaryShipping = document.getElementById('summary-shipping');
    const summaryTotal = document.getElementById('summary-total');
    const checkoutBtn = document.querySelector('.btn-checkout');

    // Helper: update cart summary UI
    function updateCartSummaryUI(data) {
        summarySubtotal.textContent = '₱' + parseFloat(data.subtotal).toLocaleString('en-US', { minimumFractionDigits: 2 });
        summaryTax.textContent = '₱' + parseFloat(data.tax).toLocaleString('en-US', { minimumFractionDigits: 2 });
        summaryShipping.textContent = '₱' + parseFloat(data.shipping_fee).toLocaleString('en-US', { minimumFractionDigits: 2 });
        summaryTotal.textContent = '₱' + parseFloat(data.total).toLocaleString('en-US', { minimumFractionDigits: 2 });
        cartItemCount.textContent = data.item_count;
        checkoutBtn.disabled = data.item_count === 0;
    }

    // Helper: update cart count in navbar
    function updateNavbarCartCount(count) {
        document.querySelectorAll('.cart-count').forEach(el => el.textContent = count);
    }

    // Helper: show empty cart message
    function showEmptyCart() {
        cartItemsContainer.innerHTML = `
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h3>Your cart is empty</h3>
                <p>Looks like you haven't added any items to your cart yet.</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Continue Shopping</a>
            </div>
        `;
        cartSummary.querySelectorAll('.summary-item span:not(:first-child)').forEach(span => span.textContent = '₱0.00');
        summaryTotal.textContent = '₱0.00';
        checkoutBtn.disabled = true;
    }

    // Quantity controls (event delegation)
    cartItemsContainer.addEventListener('click', async function(e) {
        const minusBtn = e.target.closest('.qty-btn.minus');
        const plusBtn = e.target.closest('.qty-btn.plus');
        if (minusBtn || plusBtn) {
            const cartItem = e.target.closest('.cart-item');
            if (!cartItem) return;
            const qtyInput = cartItem.querySelector('.qty-input');
            const itemId = cartItem.dataset.itemId;
            const maxStock = parseInt(qtyInput.max);
            let value = parseInt(qtyInput.value);
            if (minusBtn && value > 1) {
                value--;
            } else if (plusBtn && value < maxStock) {
                value++;
            }
            qtyInput.value = value;
            // Always update button states
            const minus = cartItem.querySelector('.qty-btn.minus');
            const plus = cartItem.querySelector('.qty-btn.plus');
            minus.disabled = value <= 1;
            plus.disabled = value >= maxStock;
            qtyInput.disabled = true;
            showLoading();
            try {
                const response = await fetch('{{ route("cart.update") }}', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ item_id: itemId, quantity: value })
                });
                const result = await response.json();
                if (result.status === 'success') {
                    cartItem.querySelector('.price').textContent = (parseFloat(cartItem.dataset.pricePerUnit) * value).toFixed(2);
                    updateCartSummaryUI(result);
                    updateNavbarCartCount(result.cart_count);
                    cartItem.classList.add('success-animation');
                    setTimeout(() => cartItem.classList.remove('success-animation'), 500);
                } else {
                    showSwalToast('error', result.message || 'Failed to update quantity');
                }
            } catch (error) {
                showSwalToast('error', 'An error occurred while updating quantity.');
            } finally {
                qtyInput.disabled = false;
                hideLoading();
            }
        }
    });

    // Remove item (event delegation)
    cartItemsContainer.addEventListener('click', async function(e) {
        const removeBtn = e.target.closest('.remove-item');
        if (removeBtn) {
            const cartItem = removeBtn.closest('.cart-item');
            const itemId = cartItem.dataset.itemId;
            const resultSwal = await Swal.fire({
                title: 'Remove Item',
                text: 'Are you sure you want to remove this item from your cart?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, remove it!',
                cancelButtonText: 'Cancel'
            });
            if (resultSwal.isConfirmed) {
                showLoading();
                try {
                    const response = await fetch('{{ route("cart.remove") }}', {
                        method: 'POST',
                        headers: { 
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ item_id: itemId })
                    });
                    const result = await response.json();
                    if (result.status === 'success') {
                        cartItem.remove();
                        updateCartSummaryUI(result);
                        updateNavbarCartCount(result.cart_count);
                        showSwalToast('success', 'Item removed from cart!');
                        if (result.item_count === 0) showEmptyCart();
                    } else {
                        showSwalToast('error', result.message || 'Failed to remove item');
                    }
                } catch (error) {
                    showSwalToast('error', 'An error occurred while removing item.');
                } finally {
                    hideLoading();
                }
            }
        }
    });

    // Clear cart
    window.clearCart = async function() {
        const resultSwal = await Swal.fire({
            title: 'Clear Cart',
            text: 'Are you sure you want to remove all items from your cart?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, clear cart!',
            cancelButtonText: 'Cancel'
        });
        if (resultSwal.isConfirmed) {
            showLoading();
            try {
                const response = await fetch('{{ route("cart.clear") }}', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                const result = await response.json();
                if (result.status === 'success') {
                    showEmptyCart();
                    updateNavbarCartCount(0);
                    showSwalToast('success', 'Cart cleared!');
                } else {
                    showSwalToast('error', result.message || 'Failed to clear cart');
                }
            } catch (error) {
                showSwalToast('error', 'An error occurred while clearing cart.');
            } finally {
                hideLoading();
            }
        }
    };

    // Checkout button
    checkoutBtn.addEventListener('click', function() {
        if (!this.disabled) {
            window.location.href = '{{ route("checkout.index") }}';
        }
    });

    // Loading state management
    function showLoading() {
        document.getElementById('loadingOverlay').style.display = 'flex';
    }

    function hideLoading() {
        document.getElementById('loadingOverlay').style.display = 'none';
    }

    // SweetAlert2 Toast Helper
    function showSwalToast(type, message) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: type,
            title: message,
            showConfirmButton: false,
            timer: 2000,
            background: '#fff',
            color: '#4b0082',
            customClass: {
                popup: 'swal2-auth-theme',
            }
        });
    }
});
</script>
@endsection 