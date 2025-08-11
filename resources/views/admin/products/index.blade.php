@extends('layouts.admin')

@section('title', 'Products Management - Moonchild Admin')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/admin_products.css') }}">
<style>
.admin-container {
    display: flex;
    min-height: 100vh;
    background: #f8f9fa;
}

.admin-sidebar {
    width: 280px;
    background: linear-gradient(135deg, #4b0082, #6a0dad);
    color: white;
    padding: 2rem 0;
    position: fixed;
    height: 100vh;
    overflow-y: auto;
    z-index: 1000;
}

.admin-main {
    flex: 1;
    margin-left: 280px;
    padding: 2rem;
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.header-welcome h1 {
    font-size: 2rem;
    font-weight: 600;
    color: #4b0082;
    margin-bottom: 0.5rem;
}

.header-welcome p {
    color: #666;
    margin: 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stats-card {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    position: relative;
    overflow: hidden;
}

.stats-card.primary {
    background: linear-gradient(135deg, #f4005e, #b70d76);
    color: white;
}

.stats-info h3 {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 1rem;
    opacity: 0.9;
}

.stats-value h4 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.trend {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
    font-weight: 600;
}

.trend.positive {
    color: #10b981;
}

.trend.negative {
    color: #ef4444;
}

.stats-compare {
    font-size: 0.9rem;
    opacity: 0.7;
    margin: 0;
}

.stats-icon {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    font-size: 2rem;
    opacity: 0.2;
}

.content-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    overflow: hidden;
}

.card-header {
    padding: 1.5rem;
    border-bottom: 1px solid #eee;
    background: #f8f9fa;
}

.header-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.search-box {
    position: relative;
    flex: 1;
    max-width: 300px;
}

.search-box i {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
}

.search-box input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 2.5rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 0.9rem;
}

.filter-actions {
    display: flex;
    gap: 1rem;
}

.filter-actions .form-select {
    min-width: 150px;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 0.9rem;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
}

.admin-table th {
    background: #f8f9fa;
    padding: 1rem;
    text-align: left;
    font-weight: 600;
    color: #4b0082;
    border-bottom: 2px solid #eee;
}

.admin-table td {
    padding: 1rem;
    border-bottom: 1px solid #eee;
    vertical-align: middle;
}

.product-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.product-info img {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    object-fit: cover;
}

.product-info h4 {
    font-size: 1rem;
    font-weight: 600;
    margin: 0 0 0.25rem 0;
    color: #333;
}

.product-id {
    font-size: 0.8rem;
    color: #666;
}

.stock-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
}

.stock-badge.in-stock {
    background: #d1fae5;
    color: #065f46;
}

.stock-badge.low-stock {
    background: #fef3c7;
    color: #92400e;
}

.stock-badge.out-of-stock {
    background: #fee2e2;
    color: #991b1b;
}

.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: capitalize;
}

.status-badge.active {
    background: #d1fae5;
    color: #065f46;
}

.status-badge.inactive {
    background: #fee2e2;
    color: #991b1b;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.btn-icon {
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    border: none;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.btn-icon:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}

.table-footer {
    padding: 1.5rem;
    border-top: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.showing-entries {
    color: #666;
    font-size: 0.9rem;
}

.pagination {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.pagination .btn {
    padding: 0.5rem 0.75rem;
    border: 1px solid #ddd;
    background: white;
    color: #666;
    text-decoration: none;
    border-radius: 6px;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.pagination .btn:hover {
    background: #f8f9fa;
    color: #333;
}

.pagination .btn.active {
    background: #f4005e;
    color: white;
    border-color: #f4005e;
}

.pagination .btn.disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

@media (max-width: 768px) {
    .admin-sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
    }
    
    .admin-sidebar.active {
        transform: translateX(0);
    }
    
    .admin-main {
        margin-left: 0;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .header-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-box {
        max-width: none;
    }
    
    .filter-actions {
        flex-wrap: wrap;
    }
}
</style>
@endsection

@section('content')
<div class="admin-container">
    <!-- Sidebar -->
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <main class="admin-main">
        <header class="admin-header">
            <div class="header-welcome">
                <h1>Products Management</h1>
                <p class="text-muted">Manage your product inventory</p>
            </div>
            <div class="header-actions">
                <div class="date-filter">
                    <i class="fas fa-calendar"></i>
                    <select class="form-select">
                        <option>All Time</option>
                        <option>This Month</option>
                        <option>Last Month</option>
                    </select>
                </div>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addProductModal">
                    <i class="fas fa-plus"></i> Add Product
                </button>
            </div>
        </header>

        <div class="dashboard-content">
            <!-- Product Stats -->
            <div class="stats-grid">
                <div class="stats-card primary">
                    <div class="stats-info">
                        <h3>Total Products</h3>
                        <div class="stats-value">
                            <h4>{{ $stats['total_products'] }}</h4>
                            <span class="trend">
                                <i class="fas fa-plus"></i>
                                {{ $stats['new_products'] }} new
                            </span>
                        </div>
                        <p class="stats-compare">across {{ $stats['categories'] }} categories</p>
                    </div>
                    <div class="stats-chart">
                        <canvas id="productsChart"></canvas>
                    </div>
                </div>
                <div class="stats-card">
                    <div class="stats-info">
                        <h3>Low Stock</h3>
                        <div class="stats-value">
                            <h4>{{ $stats['low_stock'] }}</h4>
                            <span class="trend negative">
                                <i class="fas fa-exclamation-triangle"></i>
                                Needs restock
                            </span>
                        </div>
                        <p class="stats-compare">Stock below 10 units</p>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                </div>
                <div class="stats-card">
                    <div class="stats-info">
                        <h3>Active Categories</h3>
                        <div class="stats-value">
                            <h4>{{ $stats['categories'] }}</h4>
                            <span class="trend">
                                <i class="fas fa-layer-group"></i>
                                All active
                            </span>
                        </div>
                        <p class="stats-compare">Earrings, Necklaces, etc.</p>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                </div>
            </div>

            <!-- Products Table -->
            <div class="content-card">
                <div class="card-header">
                    <div class="header-actions">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Search products...">
                        </div>
                        <div class="filter-actions">
                            <select class="form-select">
                                <option>All Categories</option>
                                <option>Earrings</option>
                                <option>Necklaces</option>
                                <option>Bracelets</option>
                            </select>
                            <select class="form-select">
                                <option>All Status</option>
                                <option>Active</option>
                                <option>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="admin-table products-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($products->count() > 0)
                                @foreach($products as $product)
                                    <tr class="{{ $product->status === 'inactive' ? 'table-secondary' : '' }}">
                                        <td>
                                            <div class="product-info">
                                                <img src="{{ asset($product->image_path ?? 'assets/images/placeholder.jpg') }}" alt="{{ $product->name }}" onerror="this.src='{{ asset('assets/images/placeholder.jpg') }}'">
                                                <div>
                                                    <h4>{{ $product->name }}</h4>
                                                    <span class="product-id">ID: {{ $product->id }}</span>
                                                    @if($product->status === 'inactive')
                                                        <span class="badge bg-secondary">Inactive</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $product->category }}</td>
                                        <td>₱{{ number_format($product->price, 2) }}</td>
                                        <td>
                                            <span class="stock-badge {{ $product->stock <= 10 ? ($product->stock == 0 ? 'out-of-stock' : 'low-stock') : 'in-stock' }}">
                                                {{ $product->stock <= 10 ? ($product->stock == 0 ? 'Out of Stock' : 'Low Stock') : 'In Stock' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="status-badge {{ $product->status }}">
                                                {{ ucfirst($product->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn btn-sm btn-icon btn-outline-primary edit-product-btn" data-bs-toggle="modal" data-bs-target="#editProductModal-{{ $product->id }}" data-product-id="{{ $product->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-icon {{ $product->status === 'active' ? 'btn-outline-warning' : 'btn-outline-success' }} toggle-status-btn" data-product-id="{{ $product->id }}" title="{{ $product->status === 'active' ? 'Deactivate Product' : 'Activate Product' }}">
                                                    <i class="fas {{ $product->status === 'active' ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-boxes fa-3x text-muted"></i>
                                        <h4 class="mt-3">No Products Found</h4>
                                        <p class="text-muted">Start by adding your first product.</p>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="table-footer">
                    <div class="showing-entries">
                        Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products
                    </div>
                    <div class="pagination">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addProductForm" class="product-form" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter product name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category" required>
                                <option value="">Select category</option>
                                <option value="Rings">Rings</option>
                                <option value="Earrings">Earrings</option>
                                <option value="Necklaces">Necklaces</option>
                                <option value="Bracelets">Bracelets</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price</label>
                            <input type="number" class="form-control" name="price" placeholder="Enter price" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stock</label>
                            <input type="number" class="form-control" name="stock" placeholder="Enter stock quantity" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Enter product description" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Product Image</label>
                        <input type="file" class="form-control" name="image" accept="image/*">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="addProductForm" class="btn btn-primary">Add Product</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Product Modals -->
@foreach($products as $product)
    <div class="modal fade" id="editProductModal-{{ $product->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Product: {{ $product->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="editProductForm-{{ $product->id }}" class="product-form" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" class="form-control" name="name" value="{{ $product->name }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Category</label>
                                <select class="form-select" name="category" required>
                                    <option value="Earrings" {{ $product->category === 'Earrings' ? 'selected' : '' }}>Earrings</option>
                                    <option value="Necklaces" {{ $product->category === 'Necklaces' ? 'selected' : '' }}>Necklaces</option>
                                    <option value="Bracelets" {{ $product->category === 'Bracelets' ? 'selected' : '' }}>Bracelets</option>
                                    <option value="Rings" {{ $product->category === 'Rings' ? 'selected' : '' }}>Rings</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price</label>
                                <input type="number" class="form-control" name="price" value="{{ $product->price }}" step="0.01" min="0" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stock</label>
                                <input type="number" class="form-control" name="stock" value="{{ $product->stock }}" min="0" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" required>{{ $product->description }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Current Image</label>
                            <img src="{{ asset($product->image_path ?? 'assets/images/placeholder.jpg') }}" alt="Current Image" class="img-thumbnail" style="max-width: 200px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Image (optional)</label>
                            <input type="file" class="form-control" name="image" accept="image/*">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="editProductForm-{{ $product->id }}" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Products Chart
new Chart(document.getElementById('productsChart'), {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
            data: [12, 19, 15, 25, 22, 30],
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

// Add Product Form
document.getElementById('addProductForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    // Debug: Log what's being sent
    console.log('Form data being sent:');
    for (let [key, value] of formData.entries()) {
        if (key === 'image') {
            console.log('Image file:', value.name, 'Size:', value.size, 'Type:', value.type);
        } else {
            console.log(key + ':', value);
        }
    }
    
    fetch('{{ route("admin.products.store") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message,
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: data.message
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'An unexpected error occurred.'
        });
    });
});

// Edit Product Forms
@foreach($products as $product)
document.getElementById('editProductForm-{{ $product->id }}').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch('{{ route("admin.products.update", $product) }}', {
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
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: data.message
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'An unexpected error occurred.'
        });
    });
});
@endforeach

// Toggle Status
document.querySelectorAll('.toggle-status-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const productId = this.dataset.productId;
        
        fetch(`/admin/products/${productId}/toggle-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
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
                    showConfirmButton: false,
                    timer: 2000
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: data.message
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'An unexpected error occurred.'
            });
        });
    });
});
</script>
@endsection
