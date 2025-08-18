@extends('layouts.admin')

@section('title', 'Admin Dashboard - Moonchild')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
@endsection

@section('content')
<div class="p-6">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Welcome Back, Admin!</h1>
            <p class="text-gray-600 mt-2">Here's what's happening with your store today.</p>
        </div>

        <!-- Overview Section - Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Sales -->
            <div class="bg-gradient-to-br from-secondary to-primary rounded-xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/80 text-sm font-medium">Total Sales</p>
                        <p class="text-3xl font-bold mt-1">₱{{ number_format($overview['thisMonthSales'], 0) }}</p>
                        <p class="text-white/70 text-sm mt-1">This Month</p>
                    </div>
                    <div class="text-white/20">
                        <i class="fas fa-chart-line text-4xl"></i>
                    </div>
                </div>
                @if($overview['salesTrend'] != 0)
                    <div class="flex items-center mt-3">
                        <i class="fas fa-arrow-{{ $overview['salesTrend'] >= 0 ? 'up' : 'down' }} text-sm mr-2"></i>
                        <span class="text-sm font-medium">{{ number_format(abs($overview['salesTrend']), 1) }}%</span>
                        <span class="text-white/70 text-xs ml-1">vs last month</span>
                    </div>
                @endif
            </div>

            <!-- Total Orders -->
            <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Orders</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $overview['thisMonthOrders'] }}</p>
                        <p class="text-gray-500 text-sm mt-1">This Month</p>
                    </div>
                    <div class="text-primary/20">
                        <i class="fas fa-shopping-bag text-4xl"></i>
                    </div>
                </div>
                @if($overview['ordersTrend'] != 0)
                    <div class="flex items-center mt-3">
                        <i class="fas fa-arrow-{{ $overview['ordersTrend'] >= 0 ? 'up' : 'down' }} text-sm mr-2 {{ $overview['ordersTrend'] >= 0 ? 'text-success' : 'text-danger' }}"></i>
                        <span class="text-sm font-medium {{ $overview['ordersTrend'] >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format(abs($overview['ordersTrend']), 1) }}%</span>
                        <span class="text-gray-500 text-xs ml-1">vs last month</span>
                    </div>
                @endif
            </div>

            <!-- Active Products -->
            <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Active Products</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $overview['activeProducts'] }}</p>
                        <p class="text-gray-500 text-sm mt-1">Across {{ $overview['totalCategories'] }} categories</p>
                    </div>
                    <div class="text-primary/20">
                        <i class="fas fa-boxes text-4xl"></i>
                    </div>
                </div>
            </div>

            <!-- Low Stock Alerts -->
            <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Low Stock Alerts</p>
                        <p class="text-3xl font-bold {{ $overview['lowStockCount'] > 0 ? 'text-warning' : 'text-success' }} mt-1">{{ $overview['lowStockCount'] }}</p>
                        <p class="text-gray-500 text-sm mt-1">{{ $overview['lowStockCount'] > 0 ? 'Need attention' : 'All good' }}</p>
                    </div>
                    <div class="text-warning/20">
                        <i class="fas fa-exclamation-triangle text-4xl"></i>
                    </div>
                </div>
                @if($overview['lowStockCount'] > 0)
                    <a href="{{ route('admin.inventory.index') }}" class="inline-block mt-3 text-warning text-sm font-medium hover:text-warning/80">
                        View Inventory <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                @endif
            </div>
        </div>

        <!-- Quick Actions Section -->
        <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('admin.inventory.index') }}" class="inline-flex items-center px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Add New Product
                </a>
                <a href="{{ route('admin.inventory.index') }}" class="inline-flex items-center px-4 py-2 bg-info text-white rounded-lg hover:bg-info/90 transition-colors">
                    <i class="fas fa-warehouse mr-2"></i>
                    Manage Inventory
                </a>
                <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center px-4 py-2 bg-success text-white rounded-lg hover:bg-success/90 transition-colors">
                    <i class="fas fa-shopping-cart mr-2"></i>
                    View All Orders
                </a>
                <a href="{{ route('admin.messages.index') }}" class="inline-flex items-center px-4 py-2 bg-warning text-white rounded-lg hover:bg-warning/90 transition-colors">
                    <i class="fas fa-envelope mr-2"></i>
                    Customer Messages
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Recent Activity Section -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg border border-gray-100">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
                    </div>
                    
                    <!-- Recent Orders -->
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-md font-medium text-gray-900">Recent Orders</h4>
                            <a href="{{ route('admin.orders.index') }}" class="text-primary text-sm hover:text-primary/80">View All</a>
                        </div>
                        @if($recentActivity['orders']->count() > 0)
                            <div class="space-y-3">
                                @foreach($recentActivity['orders'] as $order)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-10 h-10 bg-primary/10 rounded-full flex items-center justify-center">
                                                <i class="fas fa-shopping-bag text-primary text-sm"></i>
                                            </div>
                                                                                         <div>
                                                 <p class="text-sm font-medium text-gray-900">Order #{{ $order->id }}</p>
                                                 <p class="text-xs text-gray-500">{{ $order->customer->full_name ?? 'Guest' }}</p>
                                             </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-medium text-gray-900">₱{{ number_format($order->total_amount, 2) }}</p>
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                @if($order->status === 'completed') bg-success/10 text-success
                                                @elseif($order->status === 'pending') bg-warning/10 text-warning
                                                @elseif($order->status === 'processing') bg-info/10 text-info
                                                @else bg-gray-100 text-gray-800
                                                @endif">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-3"></i>
                                <p>No orders yet</p>
                            </div>
                        @endif
                    </div>

                    <!-- Recent Inquiries -->
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="text-md font-medium text-gray-900">Recent Inquiries</h4>
                            <a href="{{ route('admin.messages.index') }}" class="text-primary text-sm hover:text-primary/80">View All</a>
                        </div>
                        @if($recentActivity['inquiries']->count() > 0)
                            <div class="space-y-3">
                                @foreach($recentActivity['inquiries'] as $inquiry)
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                                        <div class="w-8 h-8 bg-info/10 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-info text-sm"></i>
                                        </div>
                                                                                 <div class="flex-1">
                                             <p class="text-sm font-medium text-gray-900">{{ $inquiry->sender->full_name ?? 'Customer' }}</p>
                                             <p class="text-xs text-gray-500">{{ Str::limit($inquiry->content, 50) }}</p>
                                         </div>
                                        <span class="text-xs text-gray-400">{{ $inquiry->created_at->diffForHumans() }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-6 text-gray-500">
                                <i class="fas fa-comments text-3xl mb-2"></i>
                                <p class="text-sm">No inquiries yet</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Top Performers Section -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg border border-gray-100">
                    <div class="p-6 border-b border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-900">Top Performers</h3>
                        <p class="text-sm text-gray-500 mt-1">Best selling products</p>
                    </div>
                    <div class="p-6">
                        @if($topPerformers->count() > 0)
                            <div class="space-y-4">
                                @foreach($topPerformers as $product)
                                    <div class="flex items-center space-x-3">
                                        <img src="{{ asset($product->image_path ?? 'assets/images/placeholder.jpg') }}" 
                                             alt="{{ $product->name }}" 
                                             class="w-12 h-12 rounded-lg object-cover">
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $product->total_sold }} sold</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-medium text-success">₱{{ number_format($product->revenue, 0) }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-chart-bar text-4xl mb-3"></i>
                                <p class="text-sm">No sales yet</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales Trend Chart -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 mb-8">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900">Sales Trend</h3>
                <p class="text-sm text-gray-500 mt-1">Last 7 days performance</p>
            </div>
            <div class="p-6">
                <div class="w-full h-80">
                    <canvas id="salesTrendChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Low Stock Products Alert -->
        @if($lowStockProducts->count() > 0)
            <div class="bg-white rounded-xl shadow-lg border border-gray-100">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900">Low Stock Products</h3>
                    <p class="text-sm text-gray-500 mt-1">Products that need restocking</p>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($lowStockProducts as $product)
                            <div class="p-4 bg-red-50 rounded-lg border border-red-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $product->category }}</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            {{ $product->stock }} left
                                        </span>
                                    </div>
                                </div>
                                <a href="{{ route('admin.inventory.index') }}" class="inline-block mt-3 text-red-600 text-sm hover:text-red-700">
                                    Restock Now <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Sales Trend Chart
const ctx = document.getElementById('salesTrendChart').getContext('2d');
const salesData = @json($salesTrend);

new Chart(ctx, {
    type: 'line',
    data: {
        labels: salesData.map(item => item.date),
        datasets: [{
            label: 'Daily Sales',
            data: salesData.map(item => item.sales),
            borderColor: '#8B5CF6',
            backgroundColor: 'rgba(139, 92, 246, 0.1)',
            borderWidth: 3,
            tension: 0.4,
            fill: true,
            pointRadius: 6,
            pointBackgroundColor: '#8B5CF6',
            pointHoverRadius: 8,
            pointHoverBackgroundColor: '#7C3AED'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                titleColor: '#fff',
                bodyColor: '#fff',
                borderColor: '#8B5CF6',
                borderWidth: 1
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    borderDash: [2, 2],
                    color: '#e5e7eb'
                },
                ticks: {
                    color: '#6b7280',
                    font: {
                        family: 'Montserrat',
                        size: 12
                    },
                    callback: function(value) {
                        return '₱' + value.toLocaleString();
                    }
                }
            },
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: '#6b7280',
                    font: {
                        family: 'Montserrat',
                        size: 12
                    }
                }
            }
        },
        interaction: {
            mode: 'nearest',
            axis: 'x',
            intersect: false
        }
    }
});

// Auto-refresh dashboard data every 5 minutes
setInterval(function() {
    // You can implement AJAX refresh here if needed
    console.log('Dashboard data will refresh in 5 minutes');
}, 300000);
</script>
@endsection
