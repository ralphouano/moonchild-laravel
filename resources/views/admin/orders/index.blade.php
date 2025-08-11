@extends('layouts.admin')

@section('title', 'Orders Management - Moonchild Admin')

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

.customer-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.customer-info h4 {
    font-size: 1rem;
    font-weight: 600;
    margin: 0 0 0.25rem 0;
    color: #333;
}

.customer-info span {
    font-size: 0.8rem;
    color: #666;
}

.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: capitalize;
}

.status-badge.pending {
    background: #fef3c7;
    color: #92400e;
}

.status-badge.processing {
    background: #dbeafe;
    color: #1e40af;
}

.status-badge.shipping {
    background: #d1fae5;
    color: #065f46;
}

.status-badge.completed {
    background: #d1fae5;
    color: #065f46;
}

.status-badge.cancelled {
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
                <h1>Orders Management</h1>
                <p class="text-muted">View and manage customer orders</p>
            </div>
            <div class="header-actions">
                <div class="date-filter">
                    <i class="fas fa-calendar"></i>
                    <select class="form-select">
                        <option>Today</option>
                        <option>Last 7 Days</option>
                        <option selected>This Month</option>
                        <option>Last Month</option>
                    </select>
                </div>
            </div>
        </header>

        <div class="dashboard-content">
            <!-- Order Stats -->
            <div class="stats-grid">
                <div class="stats-card primary">
                    <div class="stats-info">
                        <h3>Total Orders</h3>
                        <div class="stats-value">
                            <h4>{{ number_format($totalOrders) }}</h4>
                        </div>
                        <p class="stats-compare">All-time orders</p>
                    </div>
                    <div class="stats-chart">
                        <canvas id="ordersChart"></canvas>
                    </div>
                </div>
                <div class="stats-card">
                    <div class="stats-info">
                        <h3>Pending Orders</h3>
                        <div class="stats-value">
                            <h4>{{ number_format($pendingOrders) }}</h4>
                            <span class="trend">Needs attention</span>
                        </div>
                        <p class="stats-compare">Orders awaiting processing</p>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="stats-card">
                    <div class="stats-info">
                        <h3>Total Revenue</h3>
                        <div class="stats-value">
                            <h4>₱{{ number_format($totalRevenue, 2) }}</h4>
                        </div>
                        <p class="stats-compare">All-time revenue</p>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-peso-sign"></i>
                    </div>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="content-card">
                <div class="card-header">
                    <div class="header-actions">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" placeholder="Search orders...">
                        </div>
                        <div class="filter-actions">
                            <select class="form-select">
                                <option value="">All Status</option>
                                <option value="pending">Pending</option>
                                <option value="processing">Processing</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            <select class="form-select">
                                <option value="">Payment Status</option>
                                <option value="paid">Paid</option>
                                <option value="unpaid">Unpaid</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="admin-table orders-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Reference #</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Remarks</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="ordersTableBody">
                            @if($orders->count() > 0)
                                @foreach($orders as $order)
                                    <tr data-order-id="{{ $order->id }}">
                                        <td>#ORD-{{ str_pad($order->id, 8, '0', STR_PAD_LEFT) }}</td>
                                        <td>
                                            <div class="customer-info">
                                                <div>
                                                    <h4>{{ $order->customer->first_name }} {{ $order->customer->last_name }}</h4>
                                                    <span class="text-muted">{{ $order->customer->email }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>₱{{ number_format($order->total_amount, 2) }}</td>
                                        <td>
                                            <div class="reference-number">
                                                <span class="ref-value">{{ $order->payment_reference ?? '' }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="status-badge {{ $order->status }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                                        <td>{{ $order->payment_method === 'gcash' ? 'Paid via GCash' : ($order->payment_method === 'bank' ? 'Paid via Bank Transfer' : '—') }}</td>
                                        <td>
                                            <div class="action-buttons">
                                                @if($order->status === 'pending')
                                                    <button class="btn btn-sm btn-success btn-approve-order" title="Approve Order" data-order-id="{{ $order->id }}">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-danger btn-decline-order" title="Decline Order" data-order-id="{{ $order->id }}">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                @endif
                                                @if($order->status === 'processing')
                                                    <button class="btn btn-sm btn-primary btn-ship-order" title="Ship Order" data-order-id="{{ $order->id }}">
                                                        <i class="fas fa-truck"></i> Ship Order
                                                    </button>
                                                @endif
                                                @if($order->status === 'shipping')
                                                    <button class="btn btn-sm btn-success btn-deliver-order" title="Mark as Delivered" data-order-id="{{ $order->id }}">
                                                        <i class="fas fa-truck-check"></i> Mark as Delivered
                                                    </button>
                                                @endif
                                                <button class="btn btn-sm btn-icon btn-view-details" title="View Details" data-bs-toggle="modal" data-bs-target="#orderDetailsModal" data-order-id="{{ $order->id }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-box-open fa-3x text-muted"></i>
                                        <h4 class="mt-3">No Orders Found</h4>
                                        <p class="text-muted">There are no orders to display yet.</p>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Order Details Modal -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Order Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Order details content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Ship Order Modal -->
<div class="modal fade" id="shipOrderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ship Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="shipOrderForm">
                    <input type="hidden" name="order_id" id="shipOrderId">
                    <div class="mb-3">
                        <label for="trackingNumber" class="form-label">Tracking Number</label>
                        <input type="text" class="form-control" id="trackingNumber" name="tracking_number" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="shipOrderForm" class="btn btn-primary">Mark as Shipped</button>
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
// Orders Chart
new Chart(document.getElementById('ordersChart'), {
    type: 'line',
    data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
            data: [30, 45, 35, 50, 40, 60, 55],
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

// Order actions
document.addEventListener('click', function(e) {
    const approveBtn = e.target.closest('.btn-approve-order');
    const declineBtn = e.target.closest('.btn-decline-order');
    const shipBtn = e.target.closest('.btn-ship-order');
    const deliverBtn = e.target.closest('.btn-deliver-order');
    const viewBtn = e.target.closest('.btn-view-details');

    if (approveBtn) {
        const orderId = approveBtn.dataset.orderId;
        updateOrderStatus(orderId, 'processing', approveBtn);
    }

    if (declineBtn) {
        const orderId = declineBtn.dataset.orderId;
        Swal.fire({
            title: 'Are you sure?',
            text: "This will decline the order and cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, decline it!'
        }).then((result) => {
            if (result.isConfirmed) {
                updateOrderStatus(orderId, 'cancelled', declineBtn);
            }
        });
    }

    if (shipBtn) {
        const orderId = shipBtn.dataset.orderId;
        document.getElementById('shipOrderId').value = orderId;
        document.getElementById('trackingNumber').value = '';
        const shipOrderModal = new bootstrap.Modal(document.getElementById('shipOrderModal'));
        shipOrderModal.show();
    }

    if (deliverBtn) {
        const orderId = deliverBtn.dataset.orderId;
        Swal.fire({
            title: 'Mark as Delivered?',
            text: 'This will mark the order as delivered.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            confirmButtonText: 'Yes, mark as delivered!'
        }).then((result) => {
            if (result.isConfirmed) {
                updateOrderStatus(orderId, 'completed', deliverBtn);
            }
        });
    }

    if (viewBtn) {
        const orderId = viewBtn.dataset.orderId;
        loadOrderDetails(orderId);
    }
});

function updateOrderStatus(orderId, newStatus, buttonElement) {
    const row = buttonElement.closest('tr');
    const originalContent = row.innerHTML;
    
    // Show loading
    row.innerHTML = `
        <td colspan="8" class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 mb-0">Updating order status...</p>
        </td>
    `;
    
    fetch(`/admin/orders/${orderId}/status`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ status: newStatus })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: data.message,
                showConfirmButton: false,
                timer: 1500
            }).then(() => {
                location.reload();
            });
        } else {
            row.innerHTML = originalContent;
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: data.message
            });
        }
    })
    .catch(error => {
        row.innerHTML = originalContent;
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'An unexpected error occurred.'
        });
    });
}

function loadOrderDetails(orderId) {
    fetch(`/admin/orders/${orderId}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            document.querySelector('#orderDetailsModal .modal-title').textContent = 'Order #' + data.order.order_code;
            document.querySelector('#orderDetailsModal .modal-body').innerHTML = data.html;
            const modal = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
            modal.show();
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
            text: 'Failed to load order details.'
        });
    });
}

// Ship order form
document.getElementById('shipOrderForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const orderId = document.getElementById('shipOrderId').value;
    const trackingNumber = document.getElementById('trackingNumber').value;
    
    if (!trackingNumber.trim()) {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Please enter a tracking number.'
        });
        return;
    }
    
    fetch(`/admin/orders/${orderId}/status`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ 
            status: 'shipping',
            tracking_number: trackingNumber
        })
    })
    .then(response => response.json())
    .then(data => {
        const modal = bootstrap.Modal.getInstance(document.getElementById('shipOrderModal'));
        modal.hide();
        
        if (data.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Order Shipped!',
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
</script>
@endsection
