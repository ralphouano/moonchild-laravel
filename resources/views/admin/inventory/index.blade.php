@extends('layouts.admin')

@section('title', 'Inventory Management - Moonchild Admin')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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

.product-info h4 {
    font-size: 1rem;
    font-weight: 600;
    margin: 0 0 0.25rem 0;
    color: #333;
}

.product-info span {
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

.batch-actions {
    padding: 1.5rem;
    border-top: 1px solid #eee;
    background: #f8f9fa;
}

.batch-actions h4 {
    margin-bottom: 1rem;
    color: #4b0082;
}

.batch-form {
    display: flex;
    gap: 1rem;
    align-items: flex-end;
    flex-wrap: wrap;
}

.batch-form .form-group {
    flex: 1;
    min-width: 200px;
}

.batch-form label {
    font-weight: 600;
    margin-bottom: 0.5rem;
    display: block;
}

.batch-form input,
.batch-form select {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 0.9rem;
}

.batch-form button {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-stock-in {
    background: #10b981;
    color: white;
}

.btn-stock-in:hover {
    background: #059669;
}

.btn-update-price {
    background: #3b82f6;
    color: white;
}

.btn-update-price:hover {
    background: #2563eb;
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
    
    .batch-form {
        flex-direction: column;
    }
    
    .batch-form .form-group {
        min-width: auto;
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
                <h1>Inventory Management</h1>
                <p class="text-muted">Manage product stock and pricing</p>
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
            </div>
        </header>

        <div class="dashboard-content">
            <!-- Inventory Stats -->
            <div class="stats-grid">
                <div class="stats-card primary">
                    <div class="stats-info">
                        <h3>Total Products</h3>
                        <div class="stats-value">
                            <h4>{{ $products->count() }}</h4>
                            <span class="trend">
                                <i class="fas fa-boxes"></i>
                                All Categories
                            </span>
                        </div>
                        <p class="stats-compare">Active inventory items</p>
                    </div>
                    <div class="stats-chart">
                        <canvas id="inventoryChart"></canvas>
                    </div>
                </div>
                <div class="stats-card">
                    <div class="stats-info">
                        <h3>Low Stock Items</h3>
                        <div class="stats-value">
                            <h4>{{ $products->where('stock', '<=', 10)->count() }}</h4>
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
                        <h3>Out of Stock</h3>
                        <div class="stats-value">
                            <h4>{{ $products->where('stock', 0)->count() }}</h4>
                            <span class="trend negative">
                                <i class="fas fa-times-circle"></i>
                                No stock
                            </span>
                        </div>
                        <p class="stats-compare">Zero stock items</p>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-times-circle"></i>
                    </div>
                </div>
            </div>

            <!-- Inventory Table -->
            <div class="content-card">
                <div class="card-header">
                    <div class="header-actions">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Search products..." id="searchProducts">
                        </div>
                        <div class="filter-actions">
                            <select class="form-select" id="categoryFilter">
                                <option value="">All Categories</option>
                                <option value="Earrings">Earrings</option>
                                <option value="Necklaces">Necklaces</option>
                                <option value="Bracelets">Bracelets</option>
                                <option value="Rings">Rings</option>
                            </select>
                            <select class="form-select" id="stockFilter">
                                <option value="">All Stock Levels</option>
                                <option value="in-stock">In Stock</option>
                                <option value="low-stock">Low Stock</option>
                                <option value="out-of-stock">Out of Stock</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="admin-table inventory-table">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="selectAll" class="form-check-input">
                                </th>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="inventoryTableBody">
                            @if($products->count() > 0)
                                @foreach($products as $product)
                                    <tr data-product-id="{{ $product->id }}">
                                        <td>
                                            <input type="checkbox" class="form-check-input product-checkbox" value="{{ $product->id }}">
                                        </td>
                                        <td>
                                            <div class="product-info">
                                                <div>
                                                    <h4>{{ $product->name }}</h4>
                                                    <span class="text-muted">ID: {{ $product->id }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $product->category }}</td>
                                        <td>₱{{ number_format($product->price, 2) }}</td>
                                        <td>
                                            <span class="stock-badge {{ $product->stock <= 10 ? ($product->stock == 0 ? 'out-of-stock' : 'low-stock') : 'in-stock' }}">
                                                {{ $product->stock <= 10 ? ($product->stock == 0 ? 'Out of Stock' : 'Low Stock') : 'In Stock' }}
                                            </span>
                                            <br>
                                            <small class="text-muted">{{ $product->stock }} units</small>
                                        </td>
                                        <td>
                                            <span class="status-badge {{ $product->status }}">
                                                {{ ucfirst($product->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn btn-sm btn-icon btn-outline-primary edit-stock-btn" title="Edit Stock" data-product-id="{{ $product->id }}" data-bs-toggle="modal" data-bs-target="#editStockModal">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-icon btn-outline-success add-stock-btn" title="Add Stock" data-product-id="{{ $product->id }}">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="fas fa-boxes fa-3x text-muted"></i>
                                        <h4 class="mt-3">No Products Found</h4>
                                        <p class="text-muted">No products available in inventory.</p>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                
                <!-- Batch Actions -->
                <div class="batch-actions">
                    <h4>Batch Operations</h4>
                    <form class="batch-form" id="batchForm">
                        <div class="form-group">
                            <label for="batchAction">Action</label>
                            <select class="form-select" id="batchAction" required>
                                <option value="">Select Action</option>
                                <option value="stock_in">Add Stock</option>
                                <option value="update_price">Update Price</option>
                            </select>
                        </div>
                        <div class="form-group" id="quantityGroup" style="display: none;">
                            <label for="batchQuantity">Quantity</label>
                            <input type="number" class="form-control" id="batchQuantity" min="1" placeholder="Enter quantity">
                        </div>
                        <div class="form-group" id="priceGroup" style="display: none;">
                            <label for="batchPrice">New Price</label>
                            <input type="number" class="form-control" id="batchPrice" min="0" step="0.01" placeholder="Enter new price">
                        </div>
                        <button type="submit" class="btn btn-stock-in" id="batchSubmit">
                            <i class="fas fa-cogs"></i> Apply Batch Action
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Edit Stock Modal -->
<div class="modal fade" id="editStockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editStockForm">
                    <input type="hidden" id="editProductId">
                    <div class="mb-3">
                        <label for="editProductName" class="form-label">Product Name</label>
                        <input type="text" class="form-control" id="editProductName" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="editCurrentStock" class="form-label">Current Stock</label>
                        <input type="number" class="form-control" id="editCurrentStock" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="editNewStock" class="form-label">New Stock Level</label>
                        <input type="number" class="form-control" id="editNewStock" min="0" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="editStockForm" class="btn btn-primary">Update Stock</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Inventory Chart
new Chart(document.getElementById('inventoryChart'), {
    type: 'doughnut',
    data: {
        labels: ['In Stock', 'Low Stock', 'Out of Stock'],
        datasets: [{
            data: [
                {{ $products->where('stock', '>', 10)->count() }},
                {{ $products->where('stock', '<=', 10)->where('stock', '>', 0)->count() }},
                {{ $products->where('stock', 0)->count() }}
            ],
            backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } }
    }
});

// Search functionality
document.getElementById('searchProducts').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#inventoryTableBody tr');
    
    rows.forEach(row => {
        const productName = row.querySelector('h4').textContent.toLowerCase();
        const category = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
        
        if (productName.includes(searchTerm) || category.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Filter functionality
document.getElementById('categoryFilter').addEventListener('change', function() {
    filterProducts();
});

document.getElementById('stockFilter').addEventListener('change', function() {
    filterProducts();
});

function filterProducts() {
    const categoryFilter = document.getElementById('categoryFilter').value;
    const stockFilter = document.getElementById('stockFilter').value;
    const rows = document.querySelectorAll('#inventoryTableBody tr');
    
    rows.forEach(row => {
        const category = row.querySelector('td:nth-child(3)').textContent;
        const stockBadge = row.querySelector('.stock-badge');
        const stockLevel = stockBadge.classList.contains('in-stock') ? 'in-stock' : 
                          stockBadge.classList.contains('low-stock') ? 'low-stock' : 'out-of-stock';
        
        const categoryMatch = !categoryFilter || category === categoryFilter;
        const stockMatch = !stockFilter || stockLevel === stockFilter;
        
        row.style.display = (categoryMatch && stockMatch) ? '' : 'none';
    });
}

// Select all functionality
document.getElementById('selectAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.product-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

// Batch action form
document.getElementById('batchAction').addEventListener('change', function() {
    const quantityGroup = document.getElementById('quantityGroup');
    const priceGroup = document.getElementById('priceGroup');
    const batchSubmit = document.getElementById('batchSubmit');
    
    quantityGroup.style.display = 'none';
    priceGroup.style.display = 'none';
    
    if (this.value === 'stock_in') {
        quantityGroup.style.display = 'block';
        batchSubmit.className = 'btn btn-stock-in';
        batchSubmit.innerHTML = '<i class="fas fa-plus"></i> Add Stock';
    } else if (this.value === 'update_price') {
        priceGroup.style.display = 'block';
        batchSubmit.className = 'btn btn-update-price';
        batchSubmit.innerHTML = '<i class="fas fa-tag"></i> Update Price';
    }
});

// Batch form submission
document.getElementById('batchForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const selectedProducts = Array.from(document.querySelectorAll('.product-checkbox:checked')).map(cb => cb.value);
    const action = document.getElementById('batchAction').value;
    
    if (selectedProducts.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'No Products Selected',
            text: 'Please select at least one product.'
        });
        return;
    }
    
    if (!action) {
        Swal.fire({
            icon: 'warning',
            title: 'No Action Selected',
            text: 'Please select an action to perform.'
        });
        return;
    }
    
    let data = {
        action: action,
        product_ids: selectedProducts
    };
    
    if (action === 'stock_in') {
        const quantity = document.getElementById('batchQuantity').value;
        if (!quantity || quantity <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Quantity',
                text: 'Please enter a valid quantity.'
            });
            return;
        }
        data.quantity = parseInt(quantity);
    } else if (action === 'update_price') {
        const price = document.getElementById('batchPrice').value;
        if (!price || price < 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Price',
                text: 'Please enter a valid price.'
            });
            return;
        }
        data.price = parseFloat(price);
    }
    
    fetch('{{ route("admin.inventory.batch-update") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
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
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'An unexpected error occurred.'
        });
    });
});

// Edit stock modal
document.querySelectorAll('.edit-stock-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const productId = this.dataset.productId;
        const row = this.closest('tr');
        const productName = row.querySelector('h4').textContent;
        const currentStock = row.querySelector('small').textContent.split(' ')[0];
        
        document.getElementById('editProductId').value = productId;
        document.getElementById('editProductName').value = productName;
        document.getElementById('editCurrentStock').value = currentStock;
        document.getElementById('editNewStock').value = currentStock;
    });
});

// Edit stock form
document.getElementById('editStockForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const productId = document.getElementById('editProductId').value;
    const newStock = document.getElementById('editNewStock').value;
    
    if (!newStock || newStock < 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Invalid Stock Level',
            text: 'Please enter a valid stock level.'
        });
        return;
    }
    
    fetch('{{ route("admin.inventory.batch-update") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            action: 'stock_in',
            product_ids: [productId],
            quantity: parseInt(newStock) - parseInt(document.getElementById('editCurrentStock').value)
        })
    })
    .then(response => response.json())
    .then(data => {
        const modal = bootstrap.Modal.getInstance(document.getElementById('editStockModal'));
        modal.hide();
        
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Stock Updated!',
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
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'An unexpected error occurred.'
        });
    });
});

// Quick add stock
document.querySelectorAll('.add-stock-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const productId = this.dataset.productId;
        const row = this.closest('tr');
        const productName = row.querySelector('h4').textContent;
        
        Swal.fire({
            title: `Add Stock to ${productName}`,
            input: 'number',
            inputLabel: 'Quantity to add',
            inputPlaceholder: 'Enter quantity',
            inputAttributes: {
                min: '1',
                step: '1'
            },
            showCancelButton: true,
            confirmButtonText: 'Add Stock',
            cancelButtonText: 'Cancel',
            inputValidator: (value) => {
                if (!value || value <= 0) {
                    return 'Please enter a valid quantity';
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("admin.inventory.batch-update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        action: 'stock_in',
                        product_ids: [productId],
                        quantity: parseInt(result.value)
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Stock Added!',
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
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'An unexpected error occurred.'
                    });
                });
            }
        });
    });
});
</script>
@endsection
