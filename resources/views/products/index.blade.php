@extends('layouts.app')

@section('title', 'Products - Moonchild Bespoke Accessories')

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

/* Additional z-index overrides for products page */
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

/* Products specific styles */



/* Custom styles for products page */
.collection-header {
    padding: 5rem 0 3.5rem;
    text-align: center;
    background-color: #fff;
    border-bottom: 1px solid #f4005e;
}

.section-heading {
    font-size: 2.8rem;
    font-weight: 600;
    color: #4b0082;
    margin-bottom: 2.5rem;
    letter-spacing: 2px;
    text-transform: uppercase;
    position: relative;
    display: inline-block;
}

.section-heading::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 3px;
    background: #f4005e;
}

.collection-main {
    padding: 4rem 0 6rem;
    background-color: #f8f9fa;
}

.filter-sidebar {
    background: #fff;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    height: fit-content;
    position: sticky;
    top: 20px;
}

.filter-section {
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #eee;
}

.filter-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.filter-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #4b0082;
    margin-bottom: 1rem;
}

.filter-option {
    display: flex;
    align-items: center;
    margin-bottom: 0.5rem;
    cursor: pointer;
}

.filter-option input[type="radio"] {
    margin-right: 0.5rem;
    accent-color: #f4005e;
}

.filter-option label {
    cursor: pointer;
    font-size: 0.9rem;
    color: #666;
    flex: 1;
}

.filter-option:hover label {
    color: #f4005e;
}

.search-box {
    position: relative;
    margin-bottom: 1rem;
}

.search-box input {
    width: 100%;
    padding: 0.8rem 1rem 0.8rem 2.5rem;
    border: 1px solid #ddd;
    border-radius: 25px;
    font-size: 0.9rem;
    transition: border-color 0.3s ease;
}

.search-box input:focus {
    outline: none;
    border-color: #f4005e;
}

.search-box i {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
}

.price-range {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.price-range input {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 0.9rem;
}

.results-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.results-count {
    color: #666;
    font-size: 0.9rem;
}

.view-options {
    display: flex;
    gap: 0.5rem;
}

.view-btn {
    padding: 0.5rem;
    border: 1px solid #ddd;
    background: #fff;
    border-radius: 5px;
    cursor: pointer;
    transition: all 0.3s ease;
    color: #666;
}

.view-btn.active {
    background: #f4005e;
    color: #fff;
    border-color: #f4005e;
}

.view-btn:hover {
    background: #f4005e;
    color: #fff;
    border-color: #f4005e;
}

.product-card {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.product-image {
    position: relative;
    overflow: hidden;
    height: 250px;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.05);
}

.product-badges {
    position: absolute;
    top: 10px;
    left: 10px;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.badge-new {
    background: #28a745;
    color: #fff;
    padding: 0.3rem 0.8rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
}

.badge-sale {
    background: #dc3545;
    color: #fff;
    padding: 0.3rem 0.8rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
}

.product-actions {
    position: absolute;
    top: 10px;
    right: 10px;
    display: flex;
    flex-direction: column;
    gap: 5px;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.product-card:hover .product-actions {
    opacity: 1;
}

.action-btn {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #f4005e;
    color: #fff;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.action-btn:hover {
    background: #d60050;
    transform: scale(1.1);
}

.product-info {
    padding: 1.5rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.product-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 0.5rem;
}

.product-title a {
    color: #333;
    text-decoration: none;
}

.product-title a:hover {
    color: #f4005e;
}

.product-category {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.product-price {
    font-size: 1.2rem;
    font-weight: 700;
    color: #f4005e;
    margin-bottom: 1rem;
}

.btn-add-to-cart {
    background: #f4005e;
    color: #fff;
    border: none;
    padding: 0.8rem 1.5rem;
    border-radius: 25px;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    text-align: center;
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

.stock-badge {
    position: absolute;
    bottom: 10px;
    left: 10px;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.stock-badge.low-stock {
    background: #ffc107;
    color: #333;
}

.stock-badge.out-of-stock {
    background: #dc3545;
    color: #fff;
}

.empty-collection {
    text-align: center;
    padding: 4rem 2rem;
    color: #666;
}

.empty-collection i {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 1rem;
}

.empty-collection h3 {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.empty-collection p {
    font-size: 1rem;
}

.pagination {
    margin-top: 3rem;
    display: flex;
    justify-content: center;
}

@media (max-width: 768px) {
    .filter-sidebar {
        margin-bottom: 2rem;
        position: static;
    }
    
    .results-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .product-card {
        margin-bottom: 1rem;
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
<!-- Collection Header -->
<div class="collection-header">
    <div class="container">
        <h1 class="section-heading">Our Products</h1>
    </div>
</div>

<!-- Collection Main -->
<div class="collection-main">
    <div class="container">
        <div class="row">
            <!-- Filter Sidebar -->
            <div class="col-lg-3">
                <div class="filter-sidebar">
                    <form method="GET" action="{{ route('products.index') }}">
                        <!-- Search Box -->
                        <div class="filter-section">
                            <h3 class="filter-title">Search</h3>
                            <div class="search-box">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products...">
                                <i class="fas fa-search"></i>
                            </div>
                        </div>

                        <!-- Category Filter -->
                        <div class="filter-section">
                            <h3 class="filter-title">Category</h3>
                            <div class="filter-option">
                                <input type="radio" id="all-categories" name="category" value="all" {{ request('category') == 'all' || !request('category') ? 'checked' : '' }}>
                                <label for="all-categories">All Categories</label>
                            </div>
                            @foreach($categories as $category)
                            <div class="filter-option">
                                <input type="radio" id="category-{{ $loop->index }}" name="category" value="{{ $category }}" {{ request('category') == $category ? 'checked' : '' }}>
                                <label for="category-{{ $loop->index }}">{{ $category }}</label>
                            </div>
                            @endforeach
                        </div>

                        <!-- Price Range -->
                        <div class="filter-section">
                            <h3 class="filter-title">Price Range</h3>
                            <div class="price-range">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min Price">
                                <span>-</span>
                                <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max Price">
                            </div>
                        </div>

                        <!-- Sort Options -->
                        <div class="filter-section">
                            <h3 class="filter-title">Sort By</h3>
                            <div class="filter-option">
                                <input type="radio" id="sort-newest" name="sort" value="newest" {{ request('sort') == 'newest' ? 'checked' : '' }}>
                                <label for="sort-newest">Newest First</label>
                            </div>
                            <div class="filter-option">
                                <input type="radio" id="sort-price-low" name="sort" value="price_low" {{ request('sort') == 'price_low' ? 'checked' : '' }}>
                                <label for="sort-price-low">Price: Low to High</label>
                            </div>
                            <div class="filter-option">
                                <input type="radio" id="sort-price-high" name="sort" value="price_high" {{ request('sort') == 'price_high' ? 'checked' : '' }}>
                                <label for="sort-price-high">Price: High to Low</label>
                            </div>
                        </div>

                        <button type="submit" class="btn-add-to-cart w-100">Apply Filters</button>
                    </form>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <!-- Results Header -->
                <div class="results-header">
                    <div class="results-count">
                        <span>{{ $products->total() }} products found</span>
                    </div>
                    <div class="view-options">
                        <button class="view-btn active" data-view="grid">
                            <i class="fas fa-th"></i>
                        </button>
                        <button class="view-btn" data-view="list">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>

                <!-- Products Grid -->
                @if($products->count() > 0)
                    <div class="row" id="products-grid">
                        @foreach($products as $product)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="product-card">
                                    <div class="product-image">
                                        <a href="{{ route('products.show', $product) }}" class="product-link">
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                        </a>
                                        
                                        <!-- Product Badges -->
                                        <div class="product-badges">
                                            @if($product->created_at->diffInDays(now()) <= 7)
                                                <span class="badge-new">New</span>
                                            @endif
                                            @if($product->stock <= 5 && $product->stock > 0)
                                                <span class="badge-sale">Low Stock</span>
                                            @endif
                                        </div>

                                        <!-- Stock Badge -->
                                        @if(!$product->isInStock())
                                            <div class="stock-badge out-of-stock">
                                                <i class="fas fa-times-circle"></i>
                                                Out of Stock
                                            </div>
                                        @elseif($product->stock <= 5)
                                            <div class="stock-badge low-stock">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                Only {{ $product->stock }} left
                                            </div>
                                        @endif

                                        <!-- Product Actions -->
                                        <div class="product-actions">
                                            <button class="action-btn btn-quick-view" data-product-id="{{ $product->id }}">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @auth
                                                @if($product->isInStock())
                                                    <form class="add-to-cart-form" data-product-id="{{ $product->id }}">
                                                        @csrf
                                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                        <input type="hidden" name="quantity" value="1">
                                                        <button type="submit" class="action-btn">
                                                            <i class="fas fa-shopping-cart"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            @endauth
                                        </div>
                                    </div>

                                    <div class="product-info">
                                        <h3 class="product-title">
                                            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                                        </h3>
                                        <div class="product-category">{{ $product->category }}</div>
                                        <div class="product-price">{{ $product->formatted_price }}</div>
                                        
                                        @auth
                                            @if($product->hasAvailableStock())
                                                <form class="add-to-cart-form" data-product-id="{{ $product->id }}">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="btn-add-to-cart">
                                                        Add to Cart
                                                    </button>
                                                </form>
                                            @else
                                                <button class="btn-add-to-cart" disabled>
                                                    {{ $product->stock > 0 ? 'Stock Reserved' : 'Out of Stock' }}
                                                </button>
                                            @endif
                                        @else
                                            <button type="button" class="btn-add-to-cart" onclick="showAuthModal()">
                                                Login to Add to Cart
                                            </button>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="pagination">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="empty-collection">
                        <i class="fas fa-box-open"></i>
                        <h3>No products found</h3>
                        <p>Try adjusting your search or filter criteria.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle add to cart forms
    const addToCartForms = document.querySelectorAll('.add-to-cart-form');
    
    addToCartForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.textContent;
            
            // Disable button and show loading
            submitButton.disabled = true;
            submitButton.textContent = 'Adding...';
            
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
                    // Show success toast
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
                    
                    // Update cart count in header if it exists
                    const cartCountElement = document.querySelector('.cart-count');
                    if (cartCountElement && data.cart_count !== undefined) {
                        cartCountElement.textContent = data.cart_count;
                    }
                } else {
                    // Show error toast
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
                // Re-enable button
                submitButton.disabled = false;
                submitButton.textContent = originalText;
            });
        });
    });

    // Handle view toggle buttons
    const viewButtons = document.querySelectorAll('.view-btn');
    const productsGrid = document.getElementById('products-grid');
    
    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const view = this.getAttribute('data-view');
            
            // Update active button
            viewButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Update grid layout
            if (view === 'list') {
                productsGrid.classList.add('list-view');
            } else {
                productsGrid.classList.remove('list-view');
            }
        });
    });

    // Handle quick view buttons
    const quickViewButtons = document.querySelectorAll('.btn-quick-view');
    quickViewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            // Quick view functionality can be implemented here
            console.log('Quick view for product:', productId);
        });
    });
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
</script> 