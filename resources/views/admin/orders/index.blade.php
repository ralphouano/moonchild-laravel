@extends('layouts.admin')

@section('title', 'Orders Management - Moonchild Admin')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <header class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Orders Management</h1>
                <p class="text-gray-600 mt-2">View and manage customer orders</p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="relative">
                    <i class="fas fa-calendar absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <select class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option>Today</option>
                        <option>Last 7 Days</option>
                        <option selected>This Month</option>
                        <option>Last Month</option>
                    </select>
                </div>
            </div>
        </div>
    </header>

    <div class="space-y-6">
            <!-- Order Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-gradient-to-r from-pink-500 to-rose-600 rounded-xl p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold opacity-90 mb-4">Total Orders</h3>
                            <div class="text-4xl font-bold mb-2">{{ number_format($totalOrders) }}</div>
                            <p class="text-sm opacity-70">All-time orders</p>
                        </div>
                        <div class="w-16 h-16 bg-white bg-opacity-20 rounded-lg flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-2xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <canvas id="ordersChart" class="w-full h-16"></canvas>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Pending Orders</h3>
                            <div class="text-4xl font-bold text-gray-900 mb-2">{{ number_format($pendingOrders) }}</div>
                            <p class="text-sm text-gray-600">Orders awaiting processing</p>
                        </div>
                        <div class="w-16 h-16 bg-yellow-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-clock text-2xl text-yellow-600"></i>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Total Revenue</h3>
                            <div class="text-4xl font-bold text-gray-900 mb-2">₱{{ number_format($totalRevenue, 2) }}</div>
                            <p class="text-sm text-gray-600">All-time revenue</p>
                        </div>
                        <div class="w-16 h-16 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-peso-sign text-2xl text-green-600"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div class="relative flex-1 max-w-md">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="text" placeholder="Search orders..." class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        </div>
                        <div class="flex gap-3">
                            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="">All Status</option>
                                <option value="pending">Pending</option>
                                <option value="processing">Processing</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                                <option value="">Payment Status</option>
                                <option value="paid">Paid</option>
                                <option value="unpaid">Unpaid</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reference #</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Remarks</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="ordersTableBody" class="bg-white divide-y divide-gray-200">
                            @if($orders->count() > 0)
                                @foreach($orders as $order)
                                    <tr data-order-id="{{ $order->id }}" class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            #ORD-{{ str_pad($order->id, 8, '0', STR_PAD_LEFT) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($order->customer)
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">{{ $order->customer->first_name }} {{ $order->customer->last_name }}</div>
                                                    <div class="text-sm text-gray-500">{{ $order->customer->email }}</div>
                                                </div>
                                            @else
                                                <div class="text-sm text-gray-500">Customer not found</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                            ₱{{ number_format($order->total_amount, 2) }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $order->payment_reference ?? '—' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                                {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                   ($order->status === 'processing' ? 'bg-blue-100 text-blue-800' : 
                                                   ($order->status === 'shipping' ? 'bg-indigo-100 text-indigo-800' : 
                                                   ($order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                                   'bg-red-100 text-red-800'))) }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                            @if($order->status === 'pending')
                                                <div class="text-xs text-gray-500 mt-1">Stock not yet reduced</div>
                                            @elseif($order->status === 'processing')
                                                <div class="text-xs text-green-600 mt-1">Stock reduced</div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $order->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $order->payment_method === 'gcash' ? 'Paid via GCash' : ($order->payment_method === 'bank' ? 'Paid via Bank Transfer' : '—') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                @if($order->status === 'pending')
                                                    <button class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 btn-approve-order" title="Approve Order & Reduce Stock" data-order-id="{{ $order->id }}">
                                                        <i class="fas fa-check mr-1"></i> Approve
                                                    </button>
                                                    <button class="inline-flex items-center px-3 py-1 border border-transparent text-xs font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 btn-decline-order" title="Decline Order" data-order-id="{{ $order->id }}">
                                                        <i class="fas fa-times mr-1"></i> Decline
                                                    </button>
                                                @endif
                                                @if($order->status === 'processing')
                                                    <button class="btn btn-sm btn-primary btn-ship-order" title="Ship Order" data-order-id="{{ $order->id }}">
                                                        <i class="fas fa-truck mr-1"></i> Ship
                                                    </button>
                                                @endif
                                                @if($order->status === 'shipping')
                                                    <button class="btn btn-sm btn-success btn-deliver-order" title="Mark as Delivered" data-order-id="{{ $order->id }}">
                                                        <i class="fas fa-truck-check mr-1"></i> Deliver
                                                    </button>
                                                @endif
                                                <button class="inline-flex items-center px-2 py-1 border border-gray-300 text-xs font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 btn-view-details" title="View Details" data-order-id="{{ $order->id }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <div class="text-gray-400">
                                            <i class="fas fa-box-open text-4xl mb-4"></i>
                                            <h4 class="text-lg font-medium text-gray-900 mt-4">No Orders Found</h4>
                                            <p class="text-gray-500">There are no orders to display yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Details Modal -->
<div id="orderDetailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium text-gray-900" id="modalTitle">Order Details</h3>
            <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeModal('orderDetailsModal')">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div id="modalBody">
            <!-- Order details content will be loaded here -->
        </div>
    </div>
</div>

<!-- Ship Order Modal -->
<div id="shipOrderModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium text-gray-900">Ship Order</h3>
            <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeModal('shipOrderModal')">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form id="shipOrderForm">
            <input type="hidden" name="order_id" id="shipOrderId">
            <div class="mb-4">
                <label for="trackingNumber" class="block text-sm font-medium text-gray-700 mb-2">Tracking Number</label>
                <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500" id="trackingNumber" name="tracking_number" required>
            </div>
            <div class="flex justify-end space-x-3">
                <button type="button" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 border border-gray-300 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500" onclick="closeModal('shipOrderModal')">Cancel</button>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 border border-transparent rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">Mark as Shipped</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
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
        showModal('shipOrderModal');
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
        method: 'PATCH',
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
            document.getElementById('modalTitle').textContent = 'Order #' + data.order.id;
            document.getElementById('modalBody').innerHTML = data.html;
            showModal('orderDetailsModal');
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
        method: 'PATCH',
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
        closeModal('shipOrderModal');
        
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

// Modal helper functions
function showModal(modalId) {
    document.getElementById(modalId).classList.remove('hidden');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}

// Close modals when clicking outside
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('fixed') && e.target.classList.contains('inset-0')) {
        e.target.classList.add('hidden');
    }
});
</script>
@endsection
