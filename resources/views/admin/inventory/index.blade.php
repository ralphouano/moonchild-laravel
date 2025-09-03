@extends('layouts.admin')

@section('title', 'Inventory Management - Moonchild Admin')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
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

.stats-card .btn {
    font-size: 0.8rem;
    padding: 0.5rem 0.75rem;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.stats-card .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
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
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <header class="admin-header">
            <div class="header-welcome">
                <h1>Inventory Management & Smart Predictions</h1>
                <p class="text-muted">Manage product stock, pricing, and AI-powered inventory insights</p>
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
                <a href="{{ route('admin.inventory.export') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-file-export"></i> Export CSV
                </a>
                <button id="openAddProduct" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Add Product
                </button>
            </div>
        </header>

        <div class="dashboard-content">
            @php
                $totalCount = $products->count();
                $lowCount = $products->where('stock', '<=', 10)->count();
                $oosCount = $products->where('stock', 0)->count();
            @endphp

            <!-- Smart Inventory Predictions Section -->
            <div class="content-card mb-4">
                <div class="card-header">
                    <div class="header-actions">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-robot text-primary me-2"></i>
                            <h5 class="mb-0">Smart Inventory Predictions</h5>
                            <span class="badge bg-primary ms-2">AI Powered</span>
                        </div>
                        <div class="filter-actions">
                            <button class="btn btn-sm btn-outline-primary" onclick="refreshPredictions()">
                                <i class="fas fa-sync-alt"></i> Refresh
                            </button>
                            <button class="btn btn-sm btn-success" onclick="scrollToInventory()">
                                <i class="fas fa-list"></i> View Inventory
                            </button>
                        </div>
                    </div>
                </div>
                <div class="p-4">
                    <!-- Quick AI Summary -->
                    <div class="alert alert-info border-0 mb-4" style="background: linear-gradient(135deg, #e0f2fe, #b3e5fc); border-left: 4px solid #0288d1;">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-lightbulb text-primary me-3" style="font-size: 1.5rem;"></i>
                            <div>
                                <h6 class="mb-1 fw-bold">AI Inventory Insights</h6>
                                <p class="mb-0 text-muted">Based on sales patterns and current stock levels, here are your inventory priorities:</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Prediction Summary Cards -->
                    <div class="stats-grid mb-4">
                        <div class="stats-card">
                            <div class="stats-info">
                                <h3>Critical Stock</h3>
                                <div class="stats-value">
                                    <h4 id="criticalCount">-</h4>
                                    <span class="trend negative">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Needs immediate attention
                                    </span>
                                </div>
                                <p class="stats-compare">Stock will run out in ≤3 days</p>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                        </div>
                        <div class="stats-card">
                            <div class="stats-info">
                                <h3>Low Stock Warning</h3>
                                <div class="stats-value">
                                    <h4 id="warningCount">-</h4>
                                    <span class="trend negative">
                                        <i class="fas fa-exclamation-circle"></i>
                                        Monitor closely
                                    </span>
                                </div>
                                <p class="stats-compare">Stock will run out in ≤7 days</p>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                        </div>
                        <div class="stats-card">
                            <div class="stats-info">
                                <h3>Restock Needed</h3>
                                <div class="stats-value">
                                    <h4 id="restockCount">-</h4>
                                    <span class="trend negative">
                                        <i class="fas fa-sync-alt"></i>
                                        Order soon
                                    </span>
                                </div>
                                <p class="stats-compare">Products requiring restock</p>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-sync-alt"></i>
                            </div>
                        </div>
                        <div class="stats-card">
                            <div class="stats-info">
                                <h3>Healthy Stock</h3>
                                <div class="stats-value">
                                    <h4 id="healthyCount">-</h4>
                                    <span class="trend positive">
                                        <i class="fas fa-check-circle"></i>
                                        Well managed
                                    </span>
                                </div>
                                <p class="stats-compare">Adequate stock levels</p>
                            </div>
                            <div class="stats-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>

                    <!-- AI Predictions Table -->
                    <div class="table-responsive">
                        <table class="admin-table" id="predictionsTable">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Current Stock</th>
                                    <th>Daily Avg</th>
                                    <th>Predicted Demand (7d)</th>
                                    <th>Days Until Stockout</th>
                                    <th>AI Status</th>
                                    <th>AI Recommendation</th>
                                </tr>
                            </thead>
                            <tbody id="predictionsTableBody">
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="spinner-border text-primary mb-2" role="status">
                                                <span class="sr-only">Loading...</span>
                                            </div>
                                            <p class="text-muted mb-0">Loading AI predictions...</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Recent Stock Movements -->
            <div class="content-card mb-4">
                <div class="card-header">
                    <div class="header-actions">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-exchange-alt text-primary me-2"></i>
                            <h5 class="mb-0">Recent Stock Movements</h5>
                        </div>
                        <div class="filter-actions">
                            <span class="text-muted small">Latest 20 entries</span>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Product</th>
                                <th>Type</th>
                                <th>Change</th>
                                <th>Before → After</th>
                                <th>Order</th>
                                <th>By</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($movements as $m)
                                <tr>
                                    <td>{{ $m->created_at->format('M d, Y H:i') }}</td>
                                    <td>{{ $m->product?->name ?? '—' }}</td>
                                    <td><span class="badge {{ $m->change < 0 ? 'bg-danger' : 'bg-success' }}">{{ str_replace('_',' ', $m->type) }}</span></td>
                                    <td>{{ $m->change }}</td>
                                    <td>{{ $m->before_stock ?? '—' }} → {{ $m->after_stock ?? '—' }}</td>
                                    <td>{{ $m->order_id ? ('#'.$m->order_id) : '—' }}</td>
                                    <td>{{ $m->performed_by ?? 'system' }}</td>
                                    <td>{{ $m->note ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No movements yet</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Products & Inventory (Combined) -->
            <div class="content-card">
                <div class="card-header">
                    <div class="header-actions">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Search products..." id="searchProducts">
                        </div>
                        <div class="filter-actions">
                            <div class="inline-flex items-center gap-2 mr-2 flex-wrap">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">Total: {{ $totalCount }}</span>
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Low: {{ $lowCount }}</span>
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">OOS: {{ $oosCount }}</span>
                                @if(($lowCount + $oosCount) > 0)
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-200 text-red-800">Attention: {{ $lowCount }} low, {{ $oosCount }} out</span>
                                @endif
                            </div>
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
                            <select class="form-select" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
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
                                <th style="width:180px">Actions</th>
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
                                                <button class="btn btn-sm btn-icon btn-outline-primary edit-stock-btn" title="Edit Stock" data-product-id="{{ $product->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-icon btn-outline-success add-stock-btn" title="Add Stock" data-product-id="{{ $product->id }}">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                                <button class="btn btn-sm btn-icon btn-outline-secondary open-edit-product" title="Edit Product" data-product-id="{{ $product->id }}">
                                                    <i class="fas fa-box"></i>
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
</div>

<!-- Add Product Modal (Tailwind) -->
<div id="addProductModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 mx-auto p-5 w-11/12 md:w-2/3 lg:w-1/2 admin-card">
        <div class="admin-card-header">
            <h5 class="text-lg font-semibold">Add New Product</h5>
            <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeModal('addProductModal')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="admin-card-body">
            <form id="addProductForm" class="product-form grid grid-cols-1 md:grid-cols-2 gap-4" enctype="multipart/form-data">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 focus:border-transparent" name="name" placeholder="Enter product name" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 focus:border-transparent" name="category" required>
                        <option value="">Select category</option>
                        <option value="Rings">Rings</option>
                        <option value="Earrings">Earrings</option>
                        <option value="Necklaces">Necklaces</option>
                        <option value="Bracelets">Bracelets</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                    <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 focus:border-transparent" name="price" placeholder="Enter price" step="0.01" min="0" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
                    <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 focus:border-transparent" name="stock" placeholder="Enter stock quantity" min="0" required>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-500 focus:border-transparent" name="description" rows="3" placeholder="Enter product description" required></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Product Image</label>
                    <input type="file" class="w-full px-3 py-2 border border-gray-300 rounded-md" name="image" accept="image/*">
                </div>
            </form>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" class="btn btn-outline" onclick="closeModal('addProductModal')">Cancel</button>
                <button type="submit" form="addProductForm" class="btn btn-primary">Add Product</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Product Modal (Tailwind) -->
<div id="editProductModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 mx-auto p-5 w-11/12 md:w-2/3 lg:w-1/2 admin-card">
        <div class="admin-card-header">
            <h5 class="text-lg font-semibold">Edit Product</h5>
            <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeModal('editProductModal')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="admin-card-body">
            <form id="editProductForm" class="product-form grid grid-cols-1 md:grid-cols-2 gap-4" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="product_id" id="edit_product_id">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" name="name" id="edit_name" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md" name="category" id="edit_category" required>
                        <option value="Rings">Rings</option>
                        <option value="Earrings">Earrings</option>
                        <option value="Necklaces">Necklaces</option>
                        <option value="Bracelets">Bracelets</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Price</label>
                    <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md" name="price" id="edit_price" step="0.01" min="0" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
                    <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md" name="stock" id="edit_stock" min="0" required>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md" name="description" id="edit_description" rows="3" required></textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">New Image (optional)</label>
                    <input type="file" class="w-full px-3 py-2 border border-gray-300 rounded-md" name="image" accept="image/*">
                </div>
            </form>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" class="btn btn-outline" onclick="closeModal('editProductModal')">Cancel</button>
                <button type="submit" form="editProductForm" class="btn btn-primary">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Stock Modal (Tailwind) -->
<div id="editStockModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 w-11/12 md:w-1/3 admin-card">
        <div class="admin-card-header">
            <h5 class="text-lg font-semibold">Edit Stock</h5>
            <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeModal('editStockModal')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="admin-card-body">
            <form id="editStockForm" class="space-y-3">
                <input type="hidden" id="editProductId">
                <div>
                    <label for="editProductName" class="block text-sm font-medium text-gray-700 mb-1">Product Name</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md" id="editProductName" readonly>
                </div>
                <div>
                    <label for="editCurrentStock" class="block text-sm font-medium text-gray-700 mb-1">Current Stock</label>
                    <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md" id="editCurrentStock" readonly>
                </div>
                <div>
                    <label for="editNewStock" class="block text-sm font-medium text-gray-700 mb-1">New Stock Level</label>
                    <input type="number" class="w-full px-3 py-2 border border-gray-300 rounded-md" id="editNewStock" min="0" required>
                </div>
            </form>
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" class="btn btn-outline" onclick="closeModal('editStockModal')">Cancel</button>
                <button type="submit" form="editStockForm" class="btn btn-primary">Update Stock</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Tailwind modal helpers
function openModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.remove('hidden');
}
function closeModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.add('hidden');
}

// Open Add Product (Tailwind)
document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('openAddProduct');
    if (btn) {
        btn.addEventListener('click', function () { openModal('addProductModal'); });
    }
});

// Chart removed - Smart Predictions provide better insights

// Add Product form submit
document.addEventListener('DOMContentLoaded', function() {
  const addProductForm = document.getElementById('addProductForm');
  if (addProductForm) {
    addProductForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const submitBtn = addProductForm.querySelector('button[type="submit"]');
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';

      const formData = new FormData(addProductForm);
      fetch('{{ route("admin.products.store") }}', {
        method: 'POST',
        body: formData,
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
      })
      .then(r => r.json())
      .then(data => {
        if (data.status === 'success') {
          closeModal('addProductModal');
          Swal.fire({
            icon: 'success',
            title: 'Product Added',
            text: data.message,
            timer: 1800,
            showConfirmButton: false
          }).then(() => location.reload());
        } else {
          let msg = data.message || 'Failed to add product';
          if (data.errors) {
            const first = Object.values(data.errors)[0];
            if (first && first[0]) msg = first[0];
          }
          Swal.fire({ icon: 'error', title: 'Error', text: msg });
        }
      })
      .catch(() => Swal.fire({ icon: 'error', title: 'Error', text: 'An unexpected error occurred.' }))
      .finally(() => { submitBtn.disabled = false; submitBtn.innerHTML = 'Add Product'; });
    });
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
    document.getElementById('statusFilter').addEventListener('change', function() {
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
        const status = row.querySelector('.status-badge').classList.contains('inactive') ? 'inactive' : 'active';
        
        const categoryMatch = !categoryFilter || category === categoryFilter;
        const stockMatch = !stockFilter || stockLevel === stockFilter;
        const statusMatch = !statusFilter || status === statusFilter;
        
        row.style.display = (categoryMatch && stockMatch && statusMatch) ? '' : 'none';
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

// Edit stock modal open (Tailwind)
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
        openModal('editStockModal');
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
        closeModal('editStockModal');
        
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

// Open edit product modal and load data
document.querySelectorAll('.open-edit-product').forEach(btn => {
  btn.addEventListener('click', function() {
    const productId = this.dataset.productId;
    fetch(`/admin/products/${productId}`)
      .then(r => r.json())
      .then(data => {
        if (data.status === 'success') {
          const p = data.product;
          document.getElementById('edit_product_id').value = p.id;
          document.getElementById('edit_name').value = p.name;
          document.getElementById('edit_category').value = p.category;
          document.getElementById('edit_price').value = p.price;
          document.getElementById('edit_stock').value = p.stock;
          document.getElementById('edit_description').value = p.description ?? '';
          openModal('editProductModal');
        }
      });
  });
});

// Edit product submit
document.getElementById('editProductForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const id = document.getElementById('edit_product_id').value;
  const formData = new FormData(this);
  fetch(`/admin/products/${id}`, {
    method: 'POST', // Laravel will treat with @method('PUT') in the form
    body: formData,
    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') }
  })
  .then(r => r.json())
  .then(data => {
    if (data.status === 'success') {
      closeModal('editProductModal');
      Swal.fire({ icon: 'success', title: 'Updated!', text: data.message, timer: 1500, showConfirmButton: false })
      .then(() => location.reload());
    } else {
      Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'Failed to update product' });
    }
  })
  .catch(() => Swal.fire({ icon: 'error', title: 'Error', text: 'An unexpected error occurred.' }));
});

// Smart Inventory Predictions
let predictionsData = [];

// Load predictions when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadInventoryPredictions();
});

function loadInventoryPredictions() {
    fetch('{{ route("admin.inventory-prediction.data") }}', {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            predictionsData = data.predictions;
            updatePredictionSummaryCards();
            renderPredictionsTable();
        }
    })
    .catch(error => {
        console.error('Error loading predictions:', error);
        showPredictionError('Failed to load inventory predictions');
    });
}

function refreshPredictions() {
    const refreshBtn = document.querySelector('button[onclick="refreshPredictions()"]');
    const originalText = refreshBtn.innerHTML;
    
    refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Refreshing...';
    refreshBtn.disabled = true;
    
    loadInventoryPredictions();
    
    setTimeout(() => {
        refreshBtn.innerHTML = originalText;
        refreshBtn.disabled = false;
    }, 1000);
}

function updatePredictionSummaryCards() {
    const critical = predictionsData.filter(p => p.status === 'critical').length;
    const warning = predictionsData.filter(p => p.status === 'warning').length;
    const healthy = predictionsData.filter(p => p.status === 'healthy').length;
    const restock = predictionsData.filter(p => p.restock_needed).length;

    document.getElementById('criticalCount').textContent = critical;
    document.getElementById('warningCount').textContent = warning;
    document.getElementById('healthyCount').textContent = healthy;
    document.getElementById('restockCount').textContent = restock;
}

function renderPredictionsTable() {
    const tbody = document.getElementById('predictionsTableBody');
    
    if (predictionsData.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center py-4">
                    <div class="d-flex flex-column align-items-center">
                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                        <p class="text-muted mb-0">No prediction data available</p>
                    </div>
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = predictionsData.map(prediction => `
        <tr class="${getStatusRowClass(prediction.status)}">
            <td>
                <div class="product-info">
                    <div>
                        <h4>${prediction.name}</h4>
                        <span class="text-muted">₱${prediction.price}</span>
                    </div>
                </div>
            </td>
            <td>
                <span class="badge bg-secondary">${prediction.category}</span>
            </td>
            <td>
                <span class="stock-badge ${getStockBadgeClass(prediction.current_stock)}">
                    ${prediction.current_stock}
                </span>
            </td>
            <td>${prediction.daily_sales_average}</td>
            <td>${prediction.predicted_demand_7_days}</td>
            <td>
                ${prediction.days_until_stockout ? 
                    `<span class="badge ${getDaysBadgeClass(prediction.days_until_stockout)}">
                        ${prediction.days_until_stockout} days
                    </span>` : 
                    '<span class="text-muted">N/A</span>'
                }
            </td>
            <td>
                <span class="badge ${getStatusBadgeClass(prediction.status)}">
                    ${prediction.status}
                </span>
            </td>
            <td>
                ${prediction.restock_needed ? 
                    `<button class="btn btn-sm btn-warning" onclick="quickRestock(${prediction.id}, '${prediction.name}', ${prediction.restock_quantity})">
                        <i class="fas fa-plus"></i> Restock ${prediction.restock_quantity}
                    </button>` : 
                    '<span class="text-muted">No action needed</span>'
                }
            </td>
        </tr>
    `).join('');
}

function getStatusRowClass(status) {
    switch(status) {
        case 'critical': return 'table-danger';
        case 'warning': return 'table-warning';
        case 'low': return 'table-info';
        case 'healthy': return 'table-success';
        default: return '';
    }
}

function getStockBadgeClass(stock) {
    if (stock === 0) return 'out-of-stock';
    if (stock <= 5) return 'low-stock';
    if (stock <= 10) return 'low-stock';
    return 'in-stock';
}

function getDaysBadgeClass(days) {
    if (days <= 3) return 'bg-danger';
    if (days <= 7) return 'bg-warning';
    if (days <= 14) return 'bg-info';
    return 'bg-success';
}

function getStatusBadgeClass(status) {
    switch(status) {
        case 'critical': return 'bg-danger';
        case 'warning': return 'bg-warning';
        case 'low': return 'bg-info';
        case 'healthy': return 'bg-success';
        default: return 'bg-secondary';
    }
}

function quickRestock(productId, productName, recommendedQuantity) {
    Swal.fire({
        title: `Quick Restock: ${productName}`,
        html: `
            <div class="text-start">
                <p class="mb-3">AI recommends restocking <strong>${recommendedQuantity}</strong> units.</p>
                <div class="form-group">
                    <label for="restockQuantity" class="form-label">Quantity to add:</label>
                    <input type="number" id="restockQuantity" class="form-control" value="${recommendedQuantity}" min="1">
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Add Stock',
        cancelButtonText: 'Cancel',
        preConfirm: () => {
            const quantity = document.getElementById('restockQuantity').value;
            if (!quantity || quantity <= 0) {
                Swal.showValidationMessage('Please enter a valid quantity');
                return false;
            }
            return parseInt(quantity);
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Use existing batch update functionality
            fetch('{{ route("admin.inventory.batch-update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    action: 'stock_in',
                    product_ids: [productId],
                    quantity: result.value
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
}

function showPredictionError(message) {
    Swal.fire({
        icon: 'error',
        title: 'Prediction Error',
        text: message
    });
}

// Navigation functions
function scrollToPredictions() {
    document.querySelector('.content-card').scrollIntoView({ 
        behavior: 'smooth',
        block: 'start'
    });
}

function scrollToInventory() {
    document.querySelectorAll('.content-card')[1].scrollIntoView({ 
        behavior: 'smooth',
        block: 'start'
    });
}
</script>
@endsection
