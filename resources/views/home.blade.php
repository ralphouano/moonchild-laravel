@extends('layouts.app')

@section('title', 'Moonchild Bespoke Accessories - Home')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/public.css') }}">
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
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

/* Additional z-index overrides for homepage */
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

.banner {
    position: relative;
    height: 100vh;
    min-height: 400px;
    overflow: hidden;
}

.banner-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.categories-section {
    padding: 6rem 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    position: relative;
    overflow: hidden;
}

.categories-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="%23ffffff" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="%23ffffff" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="%23ffffff" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="%23ffffff" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
    pointer-events: none;
}

.section-heading {
    text-align: center;
    font-size: 3.5rem;
    font-weight: 700;
    color: #4b0082;
    margin-bottom: 4rem;
    position: relative;
    text-shadow: 0 2px 10px rgba(75, 0, 130, 0.1);
}

.section-heading::after {
    content: '';
    position: absolute;
    bottom: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(135deg, #f4005e, #b70d76);
    border-radius: 2px;
}

.carousel-container {
    position: relative;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

#categoriesCarousel {
    border-radius: 30px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
    background: white;
}

.category-slide {
    position: relative;
    height: 500px;
    border-radius: 30px;
    overflow: hidden;
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.category-slide::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.3) 100%);
    z-index: 1;
}

.category-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.category-slide:hover img {
    transform: scale(1.05);
}

.category-content {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(transparent, rgba(0,0,0,0.9));
    color: white;
    padding: 3rem 2rem 2rem;
    text-align: center;
    z-index: 2;
    transform: translateY(0);
    transition: all 0.3s ease;
}

.category-slide:hover .category-content {
    transform: translateY(-10px);
}

.category-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
    letter-spacing: 1px;
}

.category-description {
    font-size: 1.2rem;
    margin-bottom: 2rem;
    opacity: 0.95;
    font-weight: 300;
    line-height: 1.6;
}

.btn-view-category {
    background: linear-gradient(135deg, #f4005e 0%, #b70d76 100%);
    color: white;
    padding: 1rem 2.5rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.1rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-block;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(244, 0, 94, 0.3);
}

.btn-view-category::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s ease;
}

.btn-view-category:hover::before {
    left: 100%;
}

.btn-view-category:hover {
    background: linear-gradient(135deg, #b70d76 0%, #f4005e 100%);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(244, 0, 94, 0.4);
}

.carousel-control-prev,
.carousel-control-next {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, rgba(244, 0, 94, 0.9), rgba(183, 13, 118, 0.9));
    border-radius: 50%;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
    z-index: 10;
}

.carousel-control-prev:hover,
.carousel-control-next:hover {
    background: linear-gradient(135deg, rgba(244, 0, 94, 1), rgba(183, 13, 118, 1));
    transform: translateY(-50%) scale(1.1);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
}

.carousel-control-prev {
    left: -30px;
}

.carousel-control-next {
    right: -30px;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
    width: 24px;
    height: 24px;
    filter: brightness(0) invert(1);
}

.carousel-indicators {
    bottom: 30px;
    z-index: 15;
    margin-bottom: 0;
}

.carousel-indicators button {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.6);
    border: 2px solid rgba(255, 255, 255, 0.8);
    margin: 0 8px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.carousel-indicators button::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: #f4005e;
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: all 0.3s ease;
}

.carousel-indicators button.active {
    background: transparent;
    border-color: #f4005e;
    transform: scale(1.2);
}

.carousel-indicators button.active::before {
    width: 100%;
    height: 100%;
}

.carousel-indicators button:hover {
    background: rgba(255, 255, 255, 0.8);
    transform: scale(1.1);
}

/* Carousel animation enhancements */
.carousel-item {
    transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.carousel-item.active {
    animation: slideIn 0.6s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Responsive improvements */
@media (max-width: 1200px) {
    .carousel-control-prev {
        left: 10px;
    }
    
    .carousel-control-next {
        right: 10px;
    }
}

@media (max-width: 768px) {
    .banner {
        height: 100vh;
    }
    
    .section-heading {
        font-size: 2.5rem;
        margin-bottom: 3rem;
    }
    
    .categories-section {
        padding: 4rem 0;
    }
    
    .category-slide {
        height: 350px;
    }
    
    .category-title {
        font-size: 2rem;
    }
    
    .category-description {
        font-size: 1rem;
    }
    
    .carousel-control-prev,
    .carousel-control-next {
        width: 50px;
        height: 50px;
    }
    
    .carousel-control-prev {
        left: 5px;
    }
    
    .carousel-control-next {
        right: 5px;
    }
}

@media (max-width: 576px) {
    .section-heading {
        font-size: 2rem;
    }
    
    .category-slide {
        height: 300px;
    }
    
    .category-content {
        padding: 2rem 1.5rem 1.5rem;
    }
    
    .category-title {
        font-size: 1.8rem;
    }
    
    .btn-view-category {
        padding: 0.8rem 2rem;
        font-size: 1rem;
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
<!-- Hero Section -->
<div class="banner">
    <img src="{{ asset('assets/images/banner.jpg') }}" alt="Banner Hands" class="banner-image">
</div>

<!-- Categories Carousel Section -->
<section class="categories-section">
    <div class="container">
        <h2 class="section-heading">Our Collections</h2>
        <div class="carousel-container">
            <div id="categoriesCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#categoriesCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Earrings"></button>
                    <button type="button" data-bs-target="#categoriesCarousel" data-bs-slide-to="1" aria-label="Bracelets"></button>
                    <button type="button" data-bs-target="#categoriesCarousel" data-bs-slide-to="2" aria-label="Necklaces"></button>
                    <button type="button" data-bs-target="#categoriesCarousel" data-bs-slide-to="3" aria-label="Rings"></button>
                    <button type="button" data-bs-target="#categoriesCarousel" data-bs-slide-to="4" aria-label="Others"></button>
                </div>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="category-slide">
                            <img src="{{ asset('assets/images/sample.jpg') }}" alt="Earrings Collection">
                            <div class="category-content">
                                <h3 class="category-title">Earrings</h3>
                                <p class="category-description">Elegant and unique earrings that make a statement. Discover our handcrafted pieces.</p>
                                <a href="{{ route('products.index', ['category' => 'earrings']) }}" class="btn-view-category">
                                    <i class="fas fa-gem me-2"></i>Explore Collection
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="category-slide">
                            <img src="{{ asset('assets/images/sample1.jpg') }}" alt="Bracelets Collection">
                            <div class="category-content">
                                <h3 class="category-title">Bracelets</h3>
                                <p class="category-description">Handcrafted bracelets for every occasion. Perfect gifts for loved ones.</p>
                                <a href="{{ route('products.index', ['category' => 'bracelets']) }}" class="btn-view-category">
                                    <i class="fas fa-heart me-2"></i>Explore Collection
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="category-slide">
                            <img src="{{ asset('assets/images/sample2.jpg') }}" alt="Necklaces Collection">
                            <div class="category-content">
                                <h3 class="category-title">Necklaces</h3>
                                <p class="category-description">Stunning necklaces that tell your story. Timeless elegance for every woman.</p>
                                <a href="{{ route('products.index', ['category' => 'necklaces']) }}" class="btn-view-category">
                                    <i class="fas fa-star me-2"></i>Explore Collection
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="category-slide">
                            <img src="{{ asset('assets/images/sample3.jpg') }}" alt="Rings Collection">
                            <div class="category-content">
                                <h3 class="category-title">Rings</h3>
                                <p class="category-description">Beautiful rings for life's special moments. Symbolic and meaningful designs.</p>
                                <a href="{{ route('products.index', ['category' => 'rings']) }}" class="btn-view-category">
                                    <i class="fas fa-diamond me-2"></i>Explore Collection
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="category-slide">
                            <img src="{{ asset('assets/images/sample4.jpg') }}" alt="Other Collections">
                            <div class="category-content">
                                <h3 class="category-title">Others</h3>
                                <p class="category-description">Discover our unique pieces and accessories. One-of-a-kind treasures.</p>
                                <a href="{{ route('products.index', ['category' => 'others']) }}" class="btn-view-category">
                                    <i class="fas fa-magic me-2"></i>Explore Collection
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#categoriesCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#categoriesCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Add bottom spacing -->
<!-- <div class="py-8"></div> -->
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize cart count
    fetchCartCount();
    
    // Enhanced carousel functionality
    initializeEnhancedCarousel();
});

function fetchCartCount() {
    @auth
        fetch('{{ route("cart.count") }}')
            .then(response => response.json())
            .then(data => {
                document.querySelectorAll('.cart-count').forEach(el => {
                    el.textContent = data.count;
                });
            })
            .catch(error => {
                console.error('Error fetching cart count:', error);
            });
    @else
        // For guests, show 0
        document.querySelectorAll('.cart-count').forEach(el => {
            el.textContent = '0';
        });
    @endauth
}

function initializeEnhancedCarousel() {
    const carousel = document.getElementById('categoriesCarousel');
    if (!carousel) return;
    
    // Add smooth scrolling behavior
    carousel.addEventListener('slide.bs.carousel', function (event) {
        const activeItem = carousel.querySelector('.carousel-item.active');
        const nextItem = carousel.querySelectorAll('.carousel-item')[event.to];
        
        if (activeItem) {
            activeItem.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
        }
        
        if (nextItem) {
            nextItem.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
        }
    });
    
    // Add hover effects for carousel controls
    const controls = carousel.querySelectorAll('.carousel-control-prev, .carousel-control-next');
    controls.forEach(control => {
        control.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-50%) scale(1.1)';
        });
        
        control.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(-50%) scale(1)';
        });
    });
    
    // Add click effects for indicators
    const indicators = carousel.querySelectorAll('.carousel-indicators button');
    indicators.forEach(indicator => {
        indicator.addEventListener('click', function() {
            // Remove active class from all indicators
            indicators.forEach(ind => ind.classList.remove('active'));
            // Add active class to clicked indicator
            this.classList.add('active');
        });
    });
    
    // Auto-hide controls on mobile after inactivity
    let hideTimeout;
    const showControls = () => {
        controls.forEach(control => {
            control.style.opacity = '1';
            control.style.visibility = 'visible';
        });
        
        clearTimeout(hideTimeout);
        hideTimeout = setTimeout(() => {
            if (window.innerWidth <= 768) {
                controls.forEach(control => {
                    control.style.opacity = '0.7';
                    control.style.visibility = 'visible';
                });
            }
        }, 3000);
    };
    
    // Show controls on carousel interaction
    carousel.addEventListener('mouseenter', showControls);
    carousel.addEventListener('touchstart', showControls);
    
    // Initialize controls visibility
    showControls();
    
    // Add keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') {
            carousel.querySelector('.carousel-control-prev').click();
        } else if (e.key === 'ArrowRight') {
            carousel.querySelector('.carousel-control-next').click();
        }
    });
    
    // Add swipe support for mobile
    let startX = 0;
    let endX = 0;
    
    carousel.addEventListener('touchstart', function(e) {
        startX = e.touches[0].clientX;
    });
    
    carousel.addEventListener('touchend', function(e) {
        endX = e.changedTouches[0].clientX;
        handleSwipe();
    });
    
    function handleSwipe() {
        const threshold = 50;
        const diff = startX - endX;
        
        if (Math.abs(diff) > threshold) {
            if (diff > 0) {
                // Swipe left - next slide
                carousel.querySelector('.carousel-control-next').click();
            } else {
                // Swipe right - previous slide
                carousel.querySelector('.carousel-control-prev').click();
            }
        }
    }
}
</script>
@endsection 