document.addEventListener('DOMContentLoaded', function() {
    // SweetAlert2 Toast Helper
    window.showSwalToast = function(type, message) {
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
    };

    // Fetch cart count
    window.fetchCartCount = async function() {
        try {
            const response = await fetch(`${window.baseUrl}/public/includes/get_cart_count.php`);
            const result = await response.json();
            if (result.status === 'success') {
                window.updateCartCount(result.count);
            }
        } catch (error) {
            console.error('Error fetching cart count:', error);
        }
    };

    // Update cart count display
    window.updateCartCount = function(count) {
        const cartCountElements = document.querySelectorAll('.cart-count');
        cartCountElements.forEach(el => {
            el.textContent = count || 0;
        });
    };

    // Initial cart count fetch
    window.fetchCartCount();

    // Helper to re-bind quick view and add-to-cart buttons after AJAX loads
    window.rebindCollectionActions = function() {
        // Quick View
        document.querySelectorAll('.btn-quick-view').forEach(button => {
            button.onclick = function(e) {
                e.preventDefault();
                const productId = this.dataset.id;
                fetch(`${window.baseUrl}/public/includes/get_product_details.php?product_id=${productId}`)
                    .then(response => response.json())
                    .then(result => {
                        if (result.status === 'success') {
                            openQuickViewModal(result.product);
                        } else {
                            window.showSwalToast('error', result.message || 'Failed to load product details');
                        }
                    })
                    .catch(error => {
                        window.showSwalToast('error', 'An error occurred while loading product details.');
                    });
            };
        });
        // Add to Cart
    document.querySelectorAll('.btn-add-to-cart').forEach(button => {
            button.onclick = async function(e) {
            e.preventDefault();
            if (button.disabled) return;
            const productId = this.dataset.productId;
            const quantity = 1;
            try {
                const authResponse = await fetch(`${window.baseUrl}/includes/check_auth.php`);
                const authResult = await authResponse.json();
                if (!authResult.isLoggedIn) {
                        window.showSwalToast('info', 'Please log in to add items to your cart.');
                    document.dispatchEvent(new Event('showCartAuthModal'));
                    return;
                }
                const response = await fetch(`${window.baseUrl}/public/includes/add_to_cart.php`, {
                    method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ product_id: productId, quantity: quantity, csrf_token: window.csrfToken })
                });
                const result = await response.json();
                if (result.status === 'success') {
                        window.showSwalToast('success', 'Item added to cart!');
                        window.fetchCartCount && window.fetchCartCount();
                } else {
                        window.showSwalToast('error', result.message || 'Failed to add to cart');
                }
            } catch (error) {
                    window.showSwalToast('error', 'An error occurred. Please try again.');
            }
            };
        });
    };
    // Initial bind
    window.rebindCollectionActions();

    // Handle cart actions after successful login
    document.addEventListener('authSuccess', async () => {
        const productId = sessionStorage.getItem('pendingCartProduct');
        const quantity = sessionStorage.getItem('pendingCartQuantity') || 1;

        if (productId) {
            try {
                const response = await fetch(`${window.baseUrl}/public/includes/add_to_cart.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: quantity,
                        csrf_token: window.csrfToken
                    })
                });
                const result = await response.json();

                if (result.status === 'success') {
                    window.showSwalToast('success', 'Item added to cart!');
                    window.fetchCartCount();
                }
            } catch (error) {
                console.error('Error adding to cart after login:', error);
            } finally {
                sessionStorage.removeItem('pendingCartProduct');
                sessionStorage.removeItem('pendingCartQuantity');
            }
        }
    });

    // Quick View Modal logic
    window.openQuickViewModal = function(product) {
        const modal = document.getElementById('quickViewModal');
        const grid = modal.querySelector('.quick-view-grid');
        // Build product details markup (customize as needed)
        grid.innerHTML = `
            <div class="row g-4 align-items-center">
                <div class="col-md-6">
                    <img src="../${product.image_path || 'assets/images/sample1.jpg'}" alt="${product.name}" style="width:100%;border-radius:10px;object-fit:cover;aspect-ratio:1/1;">
                </div>
                <div class="col-md-6">
                    <h2>${product.name}</h2>
                    <p class="text-muted mb-2">${product.category}</p>
                    <p class="h4 mb-3">₱${parseFloat(product.price).toLocaleString(undefined, {minimumFractionDigits:2})}</p>
                    <p>${product.description || ''}</p>
                    <div class="mb-3">
                        <span class="badge ${product.stock == 0 ? 'bg-danger' : (product.stock < 5 ? 'bg-warning text-dark' : 'bg-success')}">
                            ${product.stock == 0 ? 'Out of Stock' : (product.stock < 5 ? 'Low Stock: ' + product.stock : 'In Stock: ' + product.stock)}
                        </span>
                    </div>
                    <button class="btn btn-primary btn-add-to-cart" data-product-id="${product.id}" ${product.stock == 0 ? 'disabled' : ''}>${product.stock == 0 ? 'Out of Stock' : 'Add to Cart'}</button>
                </div>
            </div>
        `;
        modal.style.display = 'flex';
        setTimeout(() => { modal.classList.add('show'); }, 10);
        // Rebind add-to-cart in modal
        window.rebindCollectionActions && window.rebindCollectionActions();
    };
    // Close modal logic
    (function() {
        const modal = document.getElementById('quickViewModal');
        if (!modal) return;
        function closeModal() {
            modal.classList.remove('show');
            setTimeout(() => { modal.style.display = 'none'; }, 200);
        }
        modal.querySelector('.close-modal').onclick = closeModal;
        modal.addEventListener('click', function(e) {
            if (e.target === modal) closeModal();
        });
    })();

    // Filter tag removal logic for collections
    window.removeFilter = function(type) {
        const form = document.getElementById('filterForm');
        if (!form) return;
        if (type === 'category') {
            // Set the 'All Categories' radio to checked
            const allRadio = form.querySelector('input[name="category"][value=""]');
            if (allRadio) allRadio.checked = true;
        }
        if (type === 'search') form.querySelector('[name="search"]').value = '';
        if (type === 'price') {
            form.querySelector('[name="price_min"]').value = '';
            form.querySelector('[name="price_max"]').value = '';
        }
        if (type === 'stock') {
            const allStock = form.querySelector('input[name="stock"][value=""]');
            if (allStock) allStock.checked = true;
        }
        // Trigger AJAX reload
        form.dispatchEvent(new Event('submit', {cancelable:true, bubbles:true}));
    };
});

document.addEventListener('showLogoutModal', function() {
    Swal.fire({
        title: 'Logout',
        text: 'Are you sure you want to logout?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f4005e',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, logout!',
        cancelButtonText: 'Cancel'
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const response = await fetch(`${window.baseUrl}/public/includes/logout.php`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ csrf_token: window.csrfToken })
                });
                const data = await response.json();
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Logged out',
                        text: data.message,
                        confirmButtonColor: '#f4005e',
                        timer: 1200,
                        showConfirmButton: false
                    });
                    setTimeout(() => { window.location.href = window.baseUrl + '/public/home.php'; }, 1200);
                } else {
                    window.showSwalToast('error', data.message || 'Logout failed');
                }
            } catch (error) {
                window.showSwalToast('error', 'Logout failed. Please try again.');
            }
        }
    });
});