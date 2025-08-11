@php
// Initialize cart count from session
$cartCount = 0;
$activePage = request()->route()->getName();
@endphp
<style>
/* Modern Navbar Styles */
.navbar {
    position: sticky;
    top: 0;
    z-index: 1050;
    background: #fff;
    box-shadow: 0 2px 12px rgba(0,0,0,0.07);
    padding: 0.7rem 0;
    transition: box-shadow 0.2s;
}
.navbar .navbar-brand {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.navbar-logo {
    height: 38px;
    width: auto;
    margin-right: 0.5rem;
}
.brand-text {
    height: 22px;
    width: auto;
}
.navbar-nav .nav-link {
    color: #222 !important;
    font-weight: 500;
    padding: 0.7rem 1.1rem;
    border-radius: 8px;
    transition: background 0.2s, color 0.2s;
    position: relative;
    display: block !important;
}
.navbar-nav .nav-link.active, .navbar-nav .nav-link:focus, .navbar-nav .nav-link:hover {
    background: #f7e9f3 !important;
    color: #f4005e !important;
}
.navbar-nav {
    display: flex !important;
    align-items: center !important;
}
.navbar-nav .nav-item {
    display: block !important;
}
/* Override Tailwind CSS conflicts */
.navbar-collapse {
    display: flex !important;
}
.navbar-nav {
    flex-direction: row !important;
}
@media (max-width: 991px) {
    .navbar-collapse.collapse {
        display: none !important;
    }
    .navbar-collapse.collapse.show {
        display: flex !important;
    }
}

/* Override public.css navbar styles */
.navbar {
    background-color: #fff !important;
    position: sticky !important;
    top: 0 !important;
    z-index: 1050 !important;
    padding: 0.7rem 0 !important;
    box-shadow: 0 2px 12px rgba(0,0,0,0.07) !important;
    border-bottom: none !important;
}

.navbar .container {
    display: flex !important;
    align-items: center !important;
    padding: 0 15px !important;
}

.navbar-brand {
    display: flex !important;
    align-items: center !important;
    gap: 0.5rem !important;
    margin-right: 0 !important;
}

.navbar-collapse {
    flex-grow: 1 !important;
    display: flex !important;
    justify-content: flex-end !important;
}

.navbar-nav {
    display: flex !important;
    align-items: center !important;
    margin: 0 !important;
    padding: 0 !important;
}

.navbar-nav .nav-item {
    display: flex !important;
    align-items: center !important;
    margin: 0 !important;
}

.navbar-nav .nav-link {
    color: #222 !important;
    margin: 0 !important;
    font-size: inherit !important;
    font-weight: 500 !important;
    text-transform: none !important;
    letter-spacing: normal !important;
    padding: 0.7rem 1.1rem !important;
    border-bottom: none !important;
    border-radius: 8px !important;
    transition: background 0.2s, color 0.2s !important;
}

.navbar-nav .nav-link:hover,
.navbar-nav .nav-link.active {
    background: #f7e9f3 !important;
    color: #f4005e !important;
    border-bottom: none !important;
}

/* Dropdown styles */
.dropdown-menu {
    display: none !important;
    position: absolute !important;
    top: 100% !important;
    right: 0 !important;
    background: #fff !important;
    border: 1px solid #e9ecef !important;
    border-radius: 8px !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
    min-width: 200px !important;
    z-index: 1000 !important;
    margin-top: 0.5rem !important;
}

.dropdown-menu.show {
    display: block !important;
}

.dropdown-item {
    display: block !important;
    width: 100% !important;
    padding: 0.75rem 1rem !important;
    clear: both !important;
    font-weight: 400 !important;
    color: #212529 !important;
    text-align: inherit !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    background-color: transparent !important;
    border: 0 !important;
    border-radius: 0 !important;
    transition: background-color 0.15s ease-in-out !important;
}

.dropdown-item:hover,
.dropdown-item:focus {
    color: #1e2125 !important;
    background-color: #f8f9fa !important;
}

.dropdown-item:active {
    color: #fff !important;
    background-color: #f4005e !important;
}

.dropdown-divider {
    height: 0 !important;
    margin: 0.5rem 0 !important;
    overflow: hidden !important;
    border-top: 1px solid #e9ecef !important;
}

/* Ensure dropdown toggle arrow shows */
.dropdown-toggle::after {
    display: inline-block !important;
    margin-left: 0.4em !important;
    vertical-align: 0.1em !important;
    content: "" !important;
    border-top: 0.4em solid !important;
    border-right: 0.4em solid transparent !important;
    border-left: 0.4em solid transparent !important;
}
.navbar-nav .nav-link.disabled {
    color: #bbb;
    pointer-events: none;
    background: none;
}
.cart-icon, .message-icon {
    position: relative;
    margin-right: 0.2rem;
}
.cart-count, .message-badge {
    position: absolute;
    top: -7px;
    right: -10px;
    background: #f4005e;
    color: #fff;
    border-radius: 50%;
    min-width: 20px;
    height: 20px;
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    box-shadow: 0 1px 4px rgba(0,0,0,0.08);
    transition: transform 0.2s;
    z-index: 2;
}

.message-badge {
    background: #28a745 !important;
}
.cart-count.animate {
    transform: scale(1.2);
}
.dropdown-toggle::after {
    display: inline-block;
    margin-left: 0.4em;
    vertical-align: 0.1em;
    content: "";
    border-top: 0.4em solid;
    border-right: 0.4em solid transparent;
    border-left: 0.4em solid transparent;
}
@media (max-width: 991px) {
    .navbar .navbar-brand {
        flex-direction: row;
        gap: 0.3rem;
    }
    .navbar-nav .nav-link {
        padding: 0.7rem 0.9rem;
    }
}
@media (max-width: 575px) {
    .navbar .navbar-brand {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.1rem;
    }
    .navbar-logo {
        height: 32px;
    }
    .brand-text {
        height: 16px;
    }
}
</style>

<!-- DEBUG: Navigation Start -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('assets/images/bl-moonchild-logo.png') }}" alt="Moonchild Logo" class="navbar-logo">
            <img src="{{ asset('assets/images/bl-moonchild-brand.png') }}" alt="Moonchild Brand" class="brand-text">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link{{ $activePage === 'home' ? ' active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link{{ str_starts_with($activePage, 'products') ? ' active' : '' }}" href="{{ route('products.index') }}">Collections</a>
                </li>
                @auth
                @if(Auth::user()->role !== 'admin')
                <li class="nav-item">
                    <a class="nav-link message-icon" href="{{ route('messages.index') }}" title="Messages" aria-label="Messages">
                        <i class="fas fa-envelope"></i>
                        <span class="message-badge" id="message-badge" style="display:none;">0</span>
                    </a>
                </li>
                @endif
                @endif
                <li class="nav-item">
                    <a class="nav-link cart-icon" href="{{ route('cart.index') }}" aria-label="Cart">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count" id="cart-count">{{ $cartCount }}</span>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user"></i> <span class="d-none d-lg-inline ms-1">{{ Auth::check() ? 'Account' : 'Sign In' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">
                        @auth
                            <li><a class="dropdown-item disabled" href="#">My Account</a></li>
                            <li><a class="dropdown-item" href="{{ route('orders.index') }}">My Orders</a></li>
                            @if(Auth::user()->role !== 'admin')
                            <li><a class="dropdown-item" href="{{ route('messages.index') }}">Messages</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="#" onclick="document.dispatchEvent(new CustomEvent('showLogoutModal')); return false;">Logout</a>
                            </li>
                        @else
                            <li><a class="dropdown-item" href="#" onclick="document.dispatchEvent(new CustomEvent('showCartAuthModal')); return false;">Login</a></li>
                            <li><a class="dropdown-item" href="#" onclick="document.dispatchEvent(new CustomEvent('showCartAuthModal')); return false;">Register</a></li>
                        @endauth
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!-- DEBUG: Navigation End -->

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Navigation script loaded');
    
    // Debug: Check if navigation elements exist
    const navbarNav = document.getElementById('navbarNav');
    const navLinks = document.querySelectorAll('.nav-link');
    console.log('Navbar nav element:', navbarNav);
    console.log('Nav links found:', navLinks.length);
    
    // Initialize Bootstrap dropdowns
    const dropdownElementList = document.querySelectorAll('.dropdown-toggle');
    console.log('Dropdown elements found:', dropdownElementList.length);
    
    // Try to initialize Bootstrap dropdowns
    if (typeof bootstrap !== 'undefined') {
        console.log('Bootstrap available, initializing dropdowns');
        try {
            const dropdownList = [...dropdownElementList].map(dropdownToggleEl => new bootstrap.Dropdown(dropdownToggleEl));
            console.log('Bootstrap dropdowns initialized:', dropdownList.length);
        } catch (error) {
            console.error('Error initializing Bootstrap dropdowns:', error);
            // Fallback to manual dropdown
            dropdownElementList.forEach(dropdownToggle => {
                dropdownToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    const dropdownMenu = this.nextElementSibling;
                    if (dropdownMenu && dropdownMenu.classList.contains('dropdown-menu')) {
                        dropdownMenu.classList.toggle('show');
                        console.log('Manual dropdown toggle');
                    }
                });
            });
        }
    } else {
        console.log('Bootstrap not available, using manual dropdown');
        // Manual dropdown implementation
        dropdownElementList.forEach(dropdownToggle => {
            dropdownToggle.addEventListener('click', function(e) {
                e.preventDefault();
                const dropdownMenu = this.nextElementSibling;
                if (dropdownMenu && dropdownMenu.classList.contains('dropdown-menu')) {
                    dropdownMenu.classList.toggle('show');
                    console.log('Manual dropdown toggle');
                }
            });
        });
    }
    
    // Debug dropdown functionality
    const accountDropdown = document.getElementById('accountDropdown');
    if (accountDropdown) {
        console.log('Account dropdown found:', accountDropdown);
        accountDropdown.addEventListener('click', function(e) {
            console.log('Account dropdown clicked');
        });
    }
    
    // Animate cart count on update
    const cartCount = document.getElementById('cart-count');
    if (window.updateCartCount) {
        const origUpdate = window.updateCartCount;
        window.updateCartCount = function(count) {
            origUpdate(count);
            if (cartCount) {
                cartCount.classList.add('animate');
                setTimeout(() => cartCount.classList.remove('animate'), 350);
            }
        }
    }
    
    // Highlight active nav link (for dynamic navs)
    document.querySelectorAll('.nav-link').forEach(link => {
        if (link.href && link.href === window.location.href) {
            link.classList.add('active');
        }
    });
    
    // Load cart count on page load
    loadCartCount();
    
    // Load message count on page load (only for non-admin users)
    @if(Auth::check() && Auth::user()->role !== 'admin')
        loadMessageCount();
        
        // Auto-refresh message count every 30 seconds
        setInterval(loadMessageCount, 30000);
    @endif
    
    // Debug: Force show navigation on mobile
    const navbarToggler = document.querySelector('.navbar-toggler');
    if (navbarToggler) {
        navbarToggler.addEventListener('click', function() {
            console.log('Navbar toggler clicked');
        });
    }
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const dropdowns = document.querySelectorAll('.dropdown-menu.show');
        dropdowns.forEach(dropdown => {
            if (!dropdown.contains(e.target) && !e.target.classList.contains('dropdown-toggle')) {
                dropdown.classList.remove('show');
            }
        });
    });
    
    // Manual dropdown toggle for testing
    const dropdownToggle = document.querySelector('.dropdown-toggle');
    if (dropdownToggle) {
        dropdownToggle.addEventListener('click', function(e) {
            e.preventDefault();
            const dropdownMenu = this.nextElementSibling;
            if (dropdownMenu && dropdownMenu.classList.contains('dropdown-menu')) {
                dropdownMenu.classList.toggle('show');
                console.log('Manual dropdown toggle');
            }
        });
    }
});

function loadCartCount() {
    fetch('{{ route("cart.count") }}')
        .then(response => response.json())
        .then(data => {
            const cartCountElement = document.getElementById('cart-count');
            if (cartCountElement && data.count !== undefined) {
                cartCountElement.textContent = data.count;
            }
        })
        .catch(error => {
            console.error('Error loading cart count:', error);
        });
}

function loadMessageCount() {
    fetch('{{ route("messages.unread-count") }}')
        .then(response => response.json())
        .then(data => {
            const messageBadge = document.getElementById('message-badge');
            if (messageBadge && data.count !== undefined) {
                if (data.count > 0) {
                    messageBadge.textContent = data.count;
                    messageBadge.style.display = 'flex';
                } else {
                    messageBadge.style.display = 'none';
                }
            }
        })
        .catch(error => {
            console.error('Error loading message count:', error);
        });
}
</script>
