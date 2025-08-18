@extends('layouts.admin')

@section('title', 'Sales Report - Moonchild')

@section('content')
<div class="p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="admin-card mb-8">
            <div class="admin-card-header">
                <div>
                    <h1 class="text-2xl font-semibold">Sales Report</h1>
                    <p class="text-muted">Detailed analysis of sales performance and trends</p>
                </div>
                <a href="{{ route('admin.reports') }}" class="btn btn-outline btn-sm">Back to Reports</a>
            </div>
        </div>

        <!-- Sales Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Current Month Sales -->
            <div class="admin-card p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Current Month</p>
                        <p class="text-3xl font-bold text-gray-900">₱{{ number_format($data['current_month'] ?? 0) }}</p>
                    </div>
                </div>
            </div>

            <!-- Last Month Sales -->
            <div class="admin-card p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Last Month</p>
                        <p class="text-3xl font-bold text-gray-900">₱{{ number_format($data['last_month'] ?? 0) }}</p>
                    </div>
                </div>
            </div>

            <!-- Sales Trend -->
            <div class="admin-card p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Growth Trend</p>
                        <p class="text-3xl font-bold {{ ($data['trend'] ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ ($data['trend'] ?? 0) >= 0 ? '+' : '' }}{{ number_format($data['trend'] ?? 0, 1) }}%
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daily Sales Chart -->
        <div class="admin-card mb-8">
            <div class="admin-card-header">
                <h3 class="text-lg font-medium">Daily Sales Trend (Last 7 Days)</h3>
            </div>
            <div class="admin-card-body">
                @if(isset($data['daily_sales']) && count($data['daily_sales']) > 0)
                    <div class="h-64 flex items-end justify-between space-x-2">
                        @foreach($data['daily_sales'] as $item)
                        <div class="flex-1 flex flex-col items-center">
                            <div class="w-full bg-gray-200 rounded-t" style="height: {{ $item['sales'] > 0 ? ($item['sales'] / max(array_column($data['daily_sales'], 'sales'))) * 200 : 0 }}px">
                                <div class="w-full bg-green-500 rounded-t" style="height: 100%"></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">{{ $item['date'] }}</p>
                            <p class="text-xs font-medium text-gray-900">₱{{ number_format($item['sales']) }}</p>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No sales data available</h3>
                        <p class="mt-1 text-sm text-gray-500">Sales data will appear here once orders are placed.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Top Performing Products -->
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h3 class="text-lg font-medium">Top Performing Products</h3>
                    <p class="text-sm text-gray-500">Products with highest sales volume</p>
                </div>
            </div>
            <div class="admin-card-body">
                @if(isset($data['top_products']) && $data['top_products']->count() > 0)
                    <div class="space-y-4">
                        @foreach($data['top_products']->take(10) as $index => $product)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-sm font-semibold text-green-800">
                                    #{{ $index + 1 }}
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-900">{{ $product->name }}</p>
                                    <p class="text-sm text-gray-500">₱{{ number_format($product->price) }} per unit</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900">{{ number_format($product->total_sold ?? 0) }} units sold</p>
                                <p class="text-sm text-gray-500">₱{{ number_format(($product->total_sold ?? 0) * $product->price) }} total</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No product data available</h3>
                        <p class="mt-1 text-sm text-gray-500">Product performance data will appear here once sales are recorded.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
