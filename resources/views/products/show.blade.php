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

/*********************************
 * Product Reviews (theme styles)
 *********************************/
.product-reviews { background: #fff; border-radius: 16px; box-shadow: 0 8px 24px rgba(0,0,0,0.06); }
.product-reviews h3 { font-size: 1.6rem; font-weight: 700; color: #4b0082; border-bottom: 2px solid #f4005e; padding-bottom: .5rem; margin-bottom: 1.25rem; }
.product-reviews .rating-distribution .bg-light { background: #f3e8f6 !important; }
.product-reviews .rating-distribution .bg-warning { background: linear-gradient(90deg, #f4005e 0%, #b70d76 100%) !important; }
.product-reviews .card { border: 1px solid #f3e8f6; border-radius: 14px; }
.product-reviews .card-title { color: #4b0082; font-weight: 700; }
.product-reviews .form-select, .product-reviews .form-control { border: 2px solid #e8e8f3; border-radius: 12px; background: #fbfbfe; }
.product-reviews .form-select:focus, .product-reviews .form-control:focus { border-color: #f4005e; box-shadow: 0 0 0 4px rgba(244,0,94,.12); background: #fff; }
.product-reviews .btn-primary { background: linear-gradient(135deg, #f4005e 0%, #b70d76 50%, #4b0082 100%); border: none; border-radius: 12px; padding: .65rem 1.25rem; font-weight: 700; letter-spacing: .3px; }
.product-reviews .btn-primary:hover { filter: brightness(1.05); transform: translateY(-1px); }
.reviews-list .border { border: 1px solid #f1e6f4 !important; border-left: 4px solid #f4005e !important; border-radius: 12px; }
.reviews-list .btn-outline-secondary { border-color: #f4005e; color: #f4005e; border-width: 2px; border-radius: 9999px; padding: .35rem .75rem; font-weight: 600; }
.reviews-list .btn-outline-secondary:hover { background: #f4005e; color: #fff; }
.reviews-list .fw-bold { color: #4b0082; }
.reviews-list small.text-muted { color: #6b7280 !important; }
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

        <!-- Reviews -->
        <div class="product-reviews py-5" id="reviews">
            <div class="container">
                <h3 class="mb-3">Customer Reviews</h3>

                <div class="mb-4 d-flex align-items-center gap-3">
                    <div class="h4 m-0">{{ number_format($averageRating, 1) }}/5</div>
                    <div>Based on {{ $reviewsCount }} review{{ $reviewsCount === 1 ? '' : 's' }}</div>
                </div>

                <div class="rating-distribution mb-4">
                    @for ($i = 5; $i >= 1; $i--)
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <div style="width: 30px;">{{ $i }}★</div>
                            <div class="flex-1 bg-light" style="height:8px; border-radius:4px;">
                                <div class="bg-warning" style="height:8px; width: {{ ($ratingDistribution[$i] ?? 0) && $reviewsCount ? round(($ratingDistribution[$i] / $reviewsCount) * 100) : 0 }}%; border-radius:4px;"></div>
                            </div>
                            <div style="width: 40px;" class="text-end">{{ $ratingDistribution[$i] ?? 0 }}</div>
                        </div>
                    @endfor
                </div>

                @auth
                    <div class="card mb-4">
                        <div class="card-body">
                            @if ($userReview)
                                <h5 class="card-title">Your Review</h5>
                                <form method="POST" action="{{ route('reviews.update', $userReview) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-2">
                                        <label class="form-label">Rating</label>
                                        <select class="form-select" name="rating" required>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <option value="{{ $i }}" {{ $userReview->rating == $i ? 'selected' : '' }}>{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Title</label>
                                        <input class="form-control" type="text" name="title" value="{{ $userReview->title }}" maxlength="255">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Review</label>
                                        <textarea class="form-control" name="review" rows="3" maxlength="2000">{{ $userReview->review }}</textarea>
                                    </div>
                                    <button class="btn btn-primary" type="submit">Update Review</button>
                                    <button class="btn btn-outline-danger ms-2" formaction="{{ route('reviews.destroy', $userReview) }}" formmethod="POST" onclick="return confirm('Delete your review?')">
                                        @method('DELETE')
                                        @csrf
                                        Delete
                                    </button>
                                </form>
                            @elseif ($canReview)
                                <h5 class="card-title">Write a Review</h5>
                                <form method="POST" action="{{ route('products.reviews.store', $product) }}">
                                    @csrf
                                    <div class="mb-2">
                                        <label class="form-label">Rating</label>
                                        <select class="form-select" name="rating" required>
                                            <option value="">Select</option>
                                            @for ($i = 1; $i <= 5; $i++)
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Title</label>
                                        <input class="form-control" type="text" name="title" maxlength="255">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Review</label>
                                        <textarea class="form-control" name="review" rows="3" maxlength="2000"></textarea>
                                    </div>
                                    <button class="btn btn-primary" type="submit">Submit Review</button>
                                </form>
                            @else
                                <div class="text-muted">You must purchase this product before writing a review.</div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">Please log in to write a review.</div>
                @endauth

                <div class="reviews-list">
                    @forelse ($reviews as $review)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between">
                                <div class="fw-bold">{{ $review->user->first_name }} {{ $review->user->last_name }}</div>
                                <div>{{ $review->rating }}★</div>
                            </div>
                            @if ($review->title)
                                <div class="mt-1 fw-semibold">{{ $review->title }}</div>
                            @endif
                            @if ($review->review)
                                <div class="mt-1">{{ $review->review }}</div>
                            @endif
                            <div class="mt-2 d-flex justify-content-between align-items-center">
                                <small class="text-muted">{{ $review->created_at->diffForHumans() }} @if($review->is_verified_purchase) • Verified Purchase @endif</small>
                                @auth
                                    <form method="POST" action="{{ route('reviews.helpful', $review) }}">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-secondary" type="submit">
                                            Helpful ({{ $review->helpful_votes_count }})
                                        </button>
                                    </form>
                                @endauth
                            </div>
                        </div>
                    @empty
                        <div class="text-muted">No reviews yet.</div>
                    @endforelse

                    <div class="mt-3">
                        {{ $reviews->links() }}
                    </div>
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
