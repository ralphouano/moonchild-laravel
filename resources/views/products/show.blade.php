@extends('layouts.app')

@section('title', $product->name . ' - Moonchild Bespoke Accessories')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
/* Import exact auth modal styles from homepage */
#cartAuthModal .modal-backdrop,
#authModal .modal-backdrop {
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    background-color: rgba(0, 0, 0, 0.6) !important;
    z-index: 9998 !important;
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
}

#cartAuthModal,
#authModal {
    z-index: 9999 !important;
}

#cartAuthModal .modal-dialog,
#authModal .modal-dialog {
    z-index: 10000 !important;
}

#cartAuthModal .modal-content,
#authModal .modal-content {
    border: none;
    border-radius: 25px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 246, 253, 0.95) 100%);
    z-index: 10001 !important;
}

/* Additional z-index overrides for products show page */
#cartAuthModal .modal-body,
#authModal .modal-body {
    z-index: 10002 !important;
    pointer-events: auto !important;
}

#cartAuthModal .auth-header,
#authModal .auth-header {
    z-index: 10003 !important;
}

#cartAuthModal .btn-close,
#authModal .btn-close {
    z-index: 10004 !important;
}

.auth-card {
    max-width: 480px;
    margin: 2rem auto;
    position: relative;
}

.auth-header {
    text-align: center;
    padding: 3rem 2rem 2rem;
    background: linear-gradient(135deg, #f4005e 0%, #b70d76 50%, #4b0082 100%) !important;
    color: white !important;
    position: relative;
    overflow: hidden;
    width: 100%;
    border-radius: 25px 25px 0 0;
}

.auth-header::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
    animation: shimmer 3s ease-in-out infinite;
}

.auth-logo {
    width: 60px;
    height: 60px;
    margin-bottom: 1.5rem;
    border-radius: 50%;
    padding: 10px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.auth-header h1 {
    font-size: 2.2rem;
    font-weight: 700;
    margin: 0 0 0.5rem 0;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    letter-spacing: 1px;
    color: white !important;
    background: none !important;
    -webkit-text-fill-color: white !important;
}

.auth-header p {
    font-size: 1rem;
    opacity: 0.9;
    margin: 0;
    font-weight: 300;
    color: white !important;
}

.btn-close {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    transition: all 0.3s ease;
    z-index: 1065 !important;
}

.btn-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg);
}

.modal-body {
    padding: 2.5rem;
    background: rgba(255, 255, 255, 0.95);
}

.form-group {
    margin-bottom: 2rem;
    position: relative;
}

.form-group label {
    display: block;
    font-weight: 600;
    color: #4a4a6a;
    margin-bottom: 0.75rem;
    font-size: 0.95rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.required {
    color: #f4005e;
    margin-left: 0.25rem;
}

.input-group {
    position: relative;
    display: flex;
    align-items: center;
}

.input-icon {
    position: absolute;
    left: 1.25rem;
    top: 50%;
    transform: translateY(-50%);
    color: #9b9bb7;
    font-size: 1.1rem;
    z-index: 10;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.form-control {
    width: 100%;
    padding: 1.25rem 1.25rem 1.25rem 3.5rem;
    border: 2px solid #e8e8f3;
    border-radius: 15px;
    font-size: 1rem;
    line-height: 1.5;
    background: rgba(248, 249, 250, 0.8);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    color: #2d3748;
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
}

.form-control:focus {
    outline: none;
    border-color: #f4005e;
    background: rgba(255, 255, 255, 0.95);
    box-shadow: 0 0 0 4px rgba(244, 0, 94, 0.1);
    transform: translateY(-2px);
}

.form-control:focus + .input-icon {
    color: #f4005e;
    transform: translateY(-50%) scale(1.1);
}

.toggle-password {
    position: absolute;
    right: 1.25rem;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #9b9bb7;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    z-index: 10;
}

.toggle-password:hover {
    color: #f4005e;
    transform: translateY(-50%) scale(1.1);
}

.auth-button {
    background: linear-gradient(135deg, #f4005e 0%, #b70d76 50%, #8e0a64 100%);
    border: none;
    color: white;
    padding: 1.25rem 2rem;
    border-radius: 15px;
    font-size: 1.1rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(244, 0, 94, 0.3);
}

.auth-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(244, 0, 94, 0.4);
    background: linear-gradient(135deg, #b70d76 0%, #f4005e 50%, #ff1a75 100%);
}

.auth-button:active {
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(244, 0, 94, 0.3);
}

.verification-popup {
    border-radius: 20px !important;
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15) !important;
}

.verification-confirm-btn {
    background: linear-gradient(135deg, #f4005e, #b70d76) !important;
    border: none !important;
    border-radius: 12px !important;
    padding: 12px 24px !important;
    font-weight: 600 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    transition: all 0.3s ease !important;
}

.verification-confirm-btn:hover {
    background: linear-gradient(135deg, #b70d76, #f4005e) !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 25px rgba(244, 0, 94, 0.3) !important;
}

/* Product show specific styles */
/* Product detail page styles */
.product-detail-header {
    padding: 3rem 0 2rem;
    background-color: #fff;
    border-bottom: 1px solid #f4005e;
}

.breadcrumb {
    background: none;
    padding: 0;
    margin: 0;
}

.breadcrumb-item a {
    color: #f4005e;
    text-decoration: none;
}

.breadcrumb-item a:hover {
    color: #d60050;
}

.breadcrumb-item.active {
    color: #666;
}

.product-detail-main {
    padding: 4rem 0;
    background-color: #f8f9fa;
}

.product-image-container {
    position: relative;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}

.product-image {
    width: 100%;
    height: 500px;
    object-fit: cover;
}

.product-badge {
    position: absolute;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
    z-index: 10;
}

.product-badge.new {
    top: 20px;
    left: 20px;
    background: #28a745;
    color: #fff;
}

.product-badge.low-stock {
    top: 20px;
    right: 20px;
    background: #ffc107;
    color: #333;
}

.product-badge.out-of-stock {
    top: 20px;
    right: 20px;
    background: #dc3545;
    color: #fff;
}

.product-info {
    padding: 2rem;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.product-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 0.5rem;
}

.product-category {
    color: #666;
    font-size: 1.1rem;
    margin-bottom: 1.5rem;
}

.product-price {
    font-size: 2rem;
    font-weight: 700;
    color: #f4005e;
    margin-bottom: 1.5rem;
}

.product-description {
    color: #666;
    line-height: 1.6;
    margin-bottom: 2rem;
}

.stock-status {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 10px;
    margin-bottom: 2rem;
    border-left: 4px solid #f4005e;
}

.stock-status i {
    margin-right: 0.5rem;
}

.stock-status.in-stock {
    border-left-color: #28a745;
}

.stock-status.low-stock {
    border-left-color: #ffc107;
}

.stock-status.out-of-stock {
    border-left-color: #dc3545;
}

.quantity-selector {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2rem;
}

.quantity-controls {
    display: flex;
    align-items: center;
    border: 2px solid #ddd;
    border-radius: 25px;
    overflow: hidden;
}

.qty-btn {
    width: 40px;
    height: 40px;
    border: none;
    background: #f8f9fa;
    color: #666;
    font-size: 1.2rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.qty-btn:hover {
    background: #f4005e;
    color: #fff;
}

.qty-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.quantity-input {
    width: 60px;
    height: 40px;
    border: none;
    text-align: center;
    font-size: 1rem;
    font-weight: 600;
}

.action-buttons {
    display: flex;
    gap: 1rem;
    margin-bottom: 2rem;
}

.btn-add-to-cart {
    background: #f4005e;
    color: #fff;
    border: none;
    padding: 1rem 2rem;
    border-radius: 25px;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 1rem;
    transition: all 0.3s ease;
    cursor: pointer;
    flex: 1;
}

.btn-add-to-cart:hover {
    background: #d60050;
    color: #fff;
    transform: translateY(-2px);
}

.btn-add-to-cart:disabled {
    background: #ccc;
    cursor: not-allowed;
    transform: none;
}

.btn-back {
    background: #6c757d;
    color: #fff;
    border: none;
    padding: 1rem 2rem;
    border-radius: 25px;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 1rem;
    transition: all 0.3s ease;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

.btn-back:hover {
    background: #5a6268;
    color: #fff;
}

.related-products {
    margin-top: 4rem;
}

.related-products h3 {
    font-size: 1.8rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 2rem;
    text-align: center;
}

.related-product-card {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    height: 100%;
}

.related-product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.related-product-image {
    height: 200px;
    overflow: hidden;
}

.related-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.related-product-card:hover .related-product-image img {
    transform: scale(1.05);
}

.related-product-info {
    padding: 1rem;
}

.related-product-title {
    font-size: 1rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 0.5rem;
}

.related-product-title a {
    color: #333;
    text-decoration: none;
}

.related-product-title a:hover {
    color: #f4005e;
}

.related-product-price {
    font-size: 1.1rem;
    font-weight: 700;
    color: #f4005e;
}

@media (max-width: 768px) {
    .product-title {
        font-size: 2rem;
    }
    
    .product-price {
        font-size: 1.5rem;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .quantity-selector {
        flex-direction: column;
        align-items: flex-start;
    }
}

/* Ensure SweetAlert appears above the modal */
.swal2-container {
    z-index: 99999 !important;
}
.swal2-popup {
    z-index: 100000 !important;
}
.swal2-backdrop-show {
    z-index: 99998 !important;
}
/* Force SweetAlert to be on top of everything */
body .swal2-container {
    z-index: 99999 !important;
}
body .swal2-popup {
    z-index: 100000 !important;
}
</style>
@endsection

@section('content')
<!-- Product Detail Header -->
<div class="product-detail-header">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Product Detail Main -->
<div class="product-detail-main">
    <div class="container">
        <div class="row">
            <!-- Product Image -->
            <div class="col-lg-6 mb-4">
                <div class="product-image-container">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-image">
                    
                    <!-- Product Badges -->
                    @if($product->created_at->diffInDays(now()) <= 7)
                        <div class="product-badge new">New</div>
                    @endif
                    @if($product->stock <= 5 && $product->stock > 0)
                        <div class="product-badge low-stock">Low Stock</div>
                    @endif
                    @if(!$product->isInStock())
                        <div class="product-badge out-of-stock">Out of Stock</div>
                    @endif
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-6">
                <div class="product-info">
                    <h1 class="product-title">{{ $product->name }}</h1>
                    <div class="product-category">{{ $product->category }}</div>
                    <div class="product-price">{{ $product->formatted_price }}</div>
                    
                    <div class="product-description">
                        {{ $product->description ?: 'No description available.' }}
                    </div>

                    <!-- Stock Status -->
                    <div class="stock-status {{ $product->isInStock() ? ($product->stock <= 5 ? 'low-stock' : 'in-stock') : 'out-of-stock' }}">
                        <div class="d-flex align-items-center">
                            <i class="fas {{ $product->isInStock() ? ($product->stock <= 5 ? 'fa-exclamation-triangle text-warning' : 'fa-check-circle text-success') : 'fa-times-circle text-danger' }}"></i>
                            <span class="fw-bold ms-2">
                                @if($product->isInStock())
                                    @if($product->stock <= 5)
                                        Only {{ $product->stock }} left in stock
                                    @else
                                        In Stock ({{ $product->stock }} available)
                                    @endif
                                @else
                                    Out of Stock
                                @endif
                            </span>
                        </div>
                    </div>

                    @auth
                        @if($product->isInStock())
                            <!-- Quantity Selector -->
                            <div class="quantity-selector">
                                <label class="fw-bold text-dark">Quantity:</label>
                                <div class="quantity-controls">
                                    <button onclick="updateQuantity(-1)" id="decrease-btn" class="qty-btn">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" id="quantity-input" value="1" min="1" max="{{ $product->available_stock }}" class="quantity-input">
                                    <button onclick="updateQuantity(1)" id="increase-btn" class="qty-btn">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="action-buttons">
                                <form class="flex-1 add-to-cart-form" data-product-id="{{ $product->id }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1" id="cart-quantity">
                                    <button type="submit" class="btn-add-to-cart">
                                        <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                                    </button>
                                </form>
                                <a href="{{ route('products.index') }}" class="btn-back">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Products
                                </a>
                            </div>
                        @else
                            <div class="action-buttons">
                                <button class="btn-add-to-cart" disabled>Out of Stock</button>
                                <a href="{{ route('products.index') }}" class="btn-back">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Products
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="action-buttons">
                            <button type="button" class="btn-add-to-cart" onclick="showAuthModal()">
                                <i class="fas fa-sign-in-alt me-2"></i>Login to Add to Cart
                            </button>
                            <a href="{{ route('products.index') }}" class="btn-back">
                                <i class="fas fa-arrow-left me-2"></i>Back to Products
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="related-products">
            <div class="container">
                <h3>Related Products</h3>
                <div class="row">
                    @foreach($relatedProducts as $relatedProduct)
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="related-product-card">
                            <div class="related-product-image">
                                <a href="{{ route('products.show', $relatedProduct) }}">
                                    <img src="{{ $relatedProduct->image_url }}" alt="{{ $relatedProduct->name }}">
                                </a>
                            </div>
                            <div class="related-product-info">
                                <h4 class="related-product-title">
                                    <a href="{{ route('products.show', $relatedProduct) }}">
                                        {{ $relatedProduct->name }}
                                    </a>
                                </h4>
                                <div class="related-product-price">{{ $relatedProduct->formatted_price }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Include Auth Modal -->
{{-- Removed duplicate include; modal is already in base layout --}}

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle add to cart form
    const addToCartForm = document.querySelector('.add-to-cart-form');
    if (addToCartForm) {
        addToCartForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;
            
            // Disable button and show loading
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Adding...';
            
            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                    
                    // Update cart count
                    const cartCountElement = document.querySelector('.cart-count');
                    if (cartCountElement && data.cart_count !== undefined) {
                        cartCountElement.textContent = data.cart_count;
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Failed to add item to cart. Please try again.',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
            })
            .finally(() => {
                submitButton.disabled = false;
                submitButton.innerHTML = originalText;
            });
        });
    }
});

// Function to show auth modal
function showAuthModal() {
    const modalEl = document.getElementById('cartAuthModal');
    if (!modalEl) {
        console.error('Auth modal element #cartAuthModal not found');
        return;
    }
    const authModal = new bootstrap.Modal(modalEl);
    authModal.show();
}

// Quantity selector functions
function updateQuantity(change) {
    const input = document.getElementById('quantity-input');
    const cartInput = document.getElementById('cart-quantity');
    const decreaseBtn = document.getElementById('decrease-btn');
    const increaseBtn = document.getElementById('increase-btn');
    
    let currentValue = parseInt(input.value);
    const maxStock = {{ $product->stock }};
    
    currentValue += change;
    
    if (currentValue < 1) currentValue = 1;
    if (currentValue > maxStock) currentValue = maxStock;
    
    input.value = currentValue;
    cartInput.value = currentValue;
    
    decreaseBtn.disabled = currentValue <= 1;
    increaseBtn.disabled = currentValue >= maxStock;
}
</script>
@endsection
