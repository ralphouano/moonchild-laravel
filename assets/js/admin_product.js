document.addEventListener('DOMContentLoaded', function() {
    // Products Chart
    new Chart(document.getElementById('productsChart'), {
        type: 'line',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [{
                data: [85, 86, 87, 88, 89, 89, 89],
                borderColor: '#ffffff',
                borderWidth: 2,
                pointRadius: 0,
                tension: 0.4,
                fill: {
                    target: 'origin',
                    above: 'rgba(255, 255, 255, 0.1)'
                }
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { display: false },
                y: { display: false }
            }
        }
    });

    const overlay = document.createElement('div');
    overlay.className = 'sidebar-overlay';
    document.body.appendChild(overlay);

    const mobileNavToggle = document.querySelector('.mobile-nav-toggle');
    const adminSidebar = document.querySelector('.admin-sidebar');
    
    function toggleSidebar() {
        adminSidebar.classList.toggle('active');
        overlay.classList.toggle('active'); // Fixed syntax error
        document.body.style.overflow = adminSidebar.classList.contains('active') ? 'hidden' : '';
    }

    mobileNavToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        toggleSidebar();
    });

    overlay.addEventListener('click', toggleSidebar);

    const sidebarLinks = adminSidebar.querySelectorAll('a');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 991 && !link.id.includes('logoutLink')) {
                toggleSidebar();
            }
        });
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 991 && adminSidebar.classList.contains('active')) {
            toggleSidebar();
        }
    });

    adminSidebar.addEventListener('click', function(e) {
        e.stopPropagation();
    });

    // Image Upload Preview for Add Product Modal
    const addDropzone = document.getElementById('addDropzone');
    const addImageInput = addDropzone.querySelector('.image-input');
    const addImagePreview = document.getElementById('addImagePreview');

    addDropzone.addEventListener('click', () => addImageInput.click());
    addDropzone.addEventListener('dragover', (e) => e.preventDefault());
    addDropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            addImageInput.files = files;
            previewImage(files[0], addImagePreview);
        }
    });
    addImageInput.addEventListener('change', () => {
        if (addImageInput.files.length > 0) {
            previewImage(addImageInput.files[0], addImagePreview);
        }
    });

    // Image Upload Preview for Edit Product Modals
    document.querySelectorAll('.edit-product-btn').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const modal = document.getElementById(`editProductModal-${productId}`);
            const form = document.getElementById(`editProductForm-${productId}`);
            const currentImage = modal.querySelector('.current-image');
            const editDropzone = document.getElementById(`editDropzone-${productId}`);
            const editImageInput = editDropzone.querySelector('.image-input');
            const editImagePreview = document.getElementById(`editImagePreview-${productId}`);

            // Fetch product details
            fetch(`../public/includes/get_product_details.php?product_id=${productId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok: ' + response.statusText);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.status === 'success') {
                        const product = data.product;
                        form.querySelector('[name="name"]').value = product.name || '';
                        form.querySelector('[name="category"]').value = product.category || '';
                        form.querySelector('[name="price"]').value = product.price || 0;
                        form.querySelector('[name="stock"]').value = product.stock || 0;
                        form.querySelector('[name="description"]').value = product.description || '';
                        currentImage.src = product.image_path || '../assets/images/placeholder.jpg';
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message,
                        });
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to fetch product details: ' + error.message,
                    });
                });

            editDropzone.addEventListener('click', () => editImageInput.click());
            editDropzone.addEventListener('dragover', (e) => e.preventDefault());
            editDropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    editImageInput.files = files;
                    previewImage(files[0], editImagePreview);
                }
            });
            editImageInput.addEventListener('change', () => {
                if (editImageInput.files.length > 0) {
                    previewImage(editImageInput.files[0], editImagePreview);
                }
            });
        });
    });

    function previewImage(file, previewContainer) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewContainer.querySelector('img').src = e.target.result;
            previewContainer.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    // Clear image preview function
    window.clearImagePreview = function() {
        const addImagePreview = document.getElementById('addImagePreview');
        const addImageInput = document.querySelector('#addDropzone .image-input');
        
        if (addImagePreview) {
            addImagePreview.style.display = 'none';
            addImagePreview.querySelector('img').src = '';
        }
        
        if (addImageInput) {
            addImageInput.value = '';
        }
    };

    // Form Validation
    function validateForm(form) {
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        return isValid;
    }

    // Handle Add Product Form Submission
    document.getElementById('addProductForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        if (!validateForm(this)) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please fill in all required fields.',
            });
            return;
        }
        
        const formData = new FormData(this);

        // Show loading state
        const submitBtn = document.querySelector('button[form="addProductForm"]');
        const originalText = submitBtn ? submitBtn.textContent : 'Add Product';
        if (submitBtn) {
            submitBtn.textContent = 'Adding...';
            submitBtn.disabled = true;
        }

        fetch('includes/add_product.php', {
            method: 'POST',
            body: formData,
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.statusText);
            }
            return response.json();
        })
        .then(data => {
            // Reset button state
            if (submitBtn) {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
            
            if (data.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: data.message,
                }).then(() => {
                    location.reload(); // Refresh to show new product
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.message,
                });
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            // Reset button state
            if (submitBtn) {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
            
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to add product: ' + error.message,
            });
        });
    });

    // Handle Edit Product Form Submission
    document.querySelectorAll('[id^="editProductForm-"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!validateForm(this)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Please fill in all required fields.',
                });
                return;
            }
            
            const formData = new FormData(this);

            // Show loading state
            const formId = this.id;
            const submitBtn = document.querySelector(`button[form="${formId}"]`);
            const originalText = submitBtn ? submitBtn.textContent : 'Save Changes';
            if (submitBtn) {
                submitBtn.textContent = 'Saving...';
                submitBtn.disabled = true;
            }

            fetch('includes/update_product.php', {
                method: 'POST',
                body: formData,
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.statusText);
                }
                return response.json();
            })
            .then(data => {
                // Reset button state
                if (submitBtn) {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }
                
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: data.message,
                    }).then(() => {
                        location.reload(); // Refresh to show updated product
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message,
                    });
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                // Reset button state
                if (submitBtn) {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to update product: ' + error.message,
                });
            });
        });
    });

    // Search and Filter Functionality
    const searchInput = document.querySelector('.search-box input');
    const categoryFilter = document.querySelector('.filter-actions select:first-child');
    const statusFilter = document.querySelector('.filter-actions select:last-child');
    const productRows = document.querySelectorAll('.products-table tbody tr');

    function filterProducts() {
        const searchTerm = searchInput.value.toLowerCase();
        const categoryValue = categoryFilter.value.toLowerCase();
        const statusValue = statusFilter.value.toLowerCase();

        productRows.forEach(row => {
            const productNameElement = row.querySelector('h4');
            const productCategoryElement = row.querySelector('td:nth-child(2)');
            const productStatusElement = row.querySelector('.status-badge');
            
            const productName = productNameElement ? productNameElement.textContent.toLowerCase() : '';
            const productCategory = productCategoryElement ? productCategoryElement.textContent.toLowerCase() : '';
            const productStatus = productStatusElement ? productStatusElement.textContent.toLowerCase() : '';

            const matchesSearch = productName.includes(searchTerm);
            const matchesCategory = categoryValue === 'all categories' || productCategory === categoryValue;
            const matchesStatus = statusValue === 'all status' || productStatus === statusValue;

            if (matchesSearch && matchesCategory && matchesStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });

        updatePagination();
    }

    function updatePagination() {
        const visibleRows = Array.from(productRows).filter(row => row.style.display !== 'none');
        const showingEntries = document.querySelector('.showing-entries');
        showingEntries.textContent = `Showing ${visibleRows.length > 0 ? '1 to ' + visibleRows.length : '0'} of ${visibleRows.length} products`;
    }

    // Handle pagination links to preserve search/filter parameters
    document.querySelectorAll('.pagination a').forEach(link => {
        link.addEventListener('click', function(e) {
            // If there are active filters, we should handle this differently
            // For now, let the default link behavior work
            // In the future, this could be enhanced to work with AJAX
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', filterProducts);
    }
    if (categoryFilter) {
        categoryFilter.addEventListener('change', filterProducts);
    }
    if (statusFilter) {
        statusFilter.addEventListener('change', filterProducts);
    }

    // Date Filter Functionality
    const dateFilter = document.querySelector('.date-filter select');
    if (dateFilter) {
        dateFilter.addEventListener('change', function() {
            const selectedValue = this.value;
            // You can implement date-based filtering here
            // For now, we'll just show a message
            Swal.fire({
                icon: 'info',
                title: 'Date Filter',
                text: `Filtering by: ${selectedValue}`,
                timer: 1500,
                showConfirmButton: false
            });
        });
    }

    // Handle Deactivate/Activate Product
    document.querySelectorAll('.delete-product-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.getAttribute('data-product-id');
            const productRow = this.closest('tr');
            const productNameElement = productRow.querySelector('h4');
            const productName = productNameElement ? productNameElement.textContent : 'Product';
            const isInactive = productRow.classList.contains('table-secondary');
            
            const action = isInactive ? 'activate' : 'deactivate';
            const actionText = isInactive ? 'activate' : 'deactivate';
            const confirmText = isInactive ? 
                `Are you sure you want to activate "${productName}"? This will make it visible to customers again.` :
                `Are you sure you want to deactivate "${productName}"? This will hide it from customers but preserve order history.`;
            
            Swal.fire({
                title: `${actionText.charAt(0).toUpperCase() + actionText.slice(1)} Product?`,
                text: confirmText,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: isInactive ? '#28a745' : '#f39c12',
                cancelButtonColor: '#3085d6',
                confirmButtonText: `Yes, ${actionText} it!`
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('product_id', productId);
                    
                    const endpoint = isInactive ? 'activate_product.php' : 'deactivate_product.php';
                    
                    fetch(`includes/${endpoint}`, {
                        method: 'POST',
                        body: formData,
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok: ' + response.statusText);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: `${actionText.charAt(0).toUpperCase() + actionText.slice(1)}d!`,
                                text: data.message,
                            }).then(() => {
                                location.reload(); // Refresh to show updated status
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message,
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Fetch error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: `Failed to ${actionText} product: ` + error.message,
                        });
                    });
                }
            });
        });
    });

    document.getElementById('logoutLink').addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: "You will be logged out of your account",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#f4005e',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, logout!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'logout.php';
            }
        });
    });
});