@extends('layouts.admin')

@section('title', 'Sold Items - Moonchild Admin')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Sold Items</h1>
                <p class="text-gray-600 mt-2">Track your product sales and performance</p>
            </div>
            <div>
                <a href="{{ route('admin.sold.export') }}" class="inline-flex items-center px-3 py-2 rounded-md border border-primary text-primary hover:bg-primary hover:text-white transition">
                    <i class="fas fa-file-export mr-2"></i> Export CSV
                </a>
            </div>
        </div>

        <!-- Sales Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <!-- Total Items Sold -->
            <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Items Sold</p>
                        <div class="stats-value">
                            <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($totalItemsSold) }}</p>
                            @if($salesTrend != 0)
                                <div class="flex items-center mt-3">
                                    <i class="fas fa-arrow-{{ $salesTrend >= 0 ? 'up' : 'down' }} text-sm mr-2 {{ $salesTrend >= 0 ? 'text-success' : 'text-danger' }}"></i>
                                    <span class="text-sm font-medium {{ $salesTrend >= 0 ? 'text-success' : 'text-danger' }}">{{ number_format(abs($salesTrend), 1) }}%</span>
                                    <span class="text-gray-500 text-xs ml-1">vs last month</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="text-primary/20">
                        <i class="fas fa-shopping-bag text-4xl"></i>
                    </div>
                </div>
            </div>

            <!-- Total Revenue -->
            <div class="bg-gradient-to-br from-secondary to-primary rounded-xl p-6 text-white shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/80 text-sm font-medium">Total Revenue</p>
                        <div class="stats-value">
                            <p class="text-3xl font-bold mt-1">₱{{ number_format($totalRevenue, 2) }}</p>
                            @if($revenueTrend != 0)
                                <div class="flex items-center mt-3">
                                    <i class="fas fa-arrow-{{ $revenueTrend >= 0 ? 'up' : 'down' }} text-sm mr-2"></i>
                                    <span class="text-sm font-medium">{{ number_format(abs($revenueTrend), 1) }}%</span>
                                    <span class="text-white/70 text-xs ml-1">vs last month</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="text-white/20">
                        <i class="fas fa-chart-line text-4xl"></i>
                    </div>
                </div>
            </div>

            <!-- Average Order Value -->
            <div class="bg-white rounded-xl p-6 shadow-lg border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Average Order Value</p>
                        <div class="stats-value">
                            <p class="text-3xl font-bold text-gray-900 mt-1">₱{{ number_format($averageOrderValue, 2) }}</p>
                            <p class="text-gray-500 text-sm mt-1">Per completed order</p>
                        </div>
                    </div>
                    <div class="text-primary/20">
                        <i class="fas fa-chart-bar text-4xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Revenue Chart -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 mb-8">
            <div class="p-6 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900">Revenue Trend</h3>
                <p class="text-sm text-gray-500 mt-1">Last 7 days performance</p>
            </div>
            <div class="p-6">
                <div class="w-full h-80">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Sold Items Table -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <h3 class="text-lg font-semibold text-gray-900">Sold Items</h3>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="text" placeholder="Search sold items..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option>All Categories</option>
                            <option>Earrings</option>
                            <option>Necklaces</option>
                            <option>Bracelets</option>
                            <option>Rings</option>
                        </select>
                        <button class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90 transition-colors">
                            <i class="fas fa-download mr-2"></i>Export
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date Sold</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @if(empty($orders))
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-boxes text-4xl text-gray-400 mb-3"></i>
                                        <h4 class="text-lg font-medium text-gray-900 mb-2">No Sold Items Found</h4>
                                        <p class="text-gray-500">No completed orders with sold items yet.</p>
                                    </div>
                                </td>
                            </tr>
                        @else
                            @foreach($orders as $order)
                                <!-- Order header row -->
                                <tr class="bg-blue-50">
                                    <td colspan="8" class="px-6 py-4">
                                        <div class="flex flex-wrap items-center gap-4 text-sm">
                                            <span class="font-semibold text-blue-900">Order #{{ $order['order_id'] }}</span>
                                            <span class="text-blue-700">Date: {{ $order['date_sold']->format('M d, Y') }}</span>
                                            <span class="text-blue-700">Customer: {{ $order['customer'] }}</span>
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                {{ ucfirst($order['order_status']) }}
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                                
                                <!-- Product rows for this order -->
                                @foreach($order['items'] as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <img src="{{ asset($item->product->image_path ?? 'assets/images/placeholder.jpg') }}" 
                                                 alt="{{ $item->product->name }}" 
                                                 class="w-12 h-12 rounded-lg object-cover mr-4">
                                            <div>
                                                <h4 class="text-sm font-medium text-gray-900">{{ $item->product->name }}</h4>
                                                <span class="text-xs text-gray-500">ID: {{ $item->product->id }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        #{{ $item->order->id }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $order['customer'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $item->order->created_at->format('M d, Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        ₱{{ number_format($item->price * $item->quantity, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            {{ ucfirst($item->order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <button class="inline-flex items-center px-3 py-1 border border-primary text-primary text-xs rounded-md hover:bg-primary hover:text-white transition-colors">
                                            View Details
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
            
            <!-- Table Footer -->
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="text-sm text-gray-700">
                        Showing {{ count($orders) }} orders with sold items
                    </div>
                    <div class="flex items-center space-x-2">
                        <button class="px-3 py-1 text-sm border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 disabled:opacity-50" disabled>
                            Previous
                        </button>
                        <button class="px-3 py-1 text-sm bg-primary text-white rounded-md">1</button>
                        <button class="px-3 py-1 text-sm border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                            Next
                        </button>
                    </div>
                </div>
            </div>
        </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Revenue Chart
const ctx = document.getElementById('revenueChart').getContext('2d');
const revenueData = @json($dailyRevenue);

new Chart(ctx, {
    type: 'line',
    data: {
        labels: revenueData.map(item => item.date),
        datasets: [{
            label: 'Daily Revenue',
            data: revenueData.map(item => item.revenue),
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

// Search functionality
document.querySelector('input[placeholder="Search sold items..."]').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr:not(.bg-blue-50)');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

// Category filter
document.querySelector('select').addEventListener('change', function() {
    const category = this.value;
    if (category === 'All Categories') return;
    
    // Implement category filtering logic here
    console.log('Filtering by category:', category);
});
</script>
@endsection

