@extends('layouts.admin')

@section('title', 'Admin Dashboard - Moonchild')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/admin/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/admin_dashboard.css') }}">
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
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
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

.stats-chart {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 100px;
    height: 60px;
}

.stats-icon {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    font-size: 2rem;
    opacity: 0.2;
}

.analytics-card {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 1.5rem;
}

.analytics-card h3 {
    color: #4b0082;
    font-weight: 600;
    margin-bottom: 1.5rem;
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
                <h1>Welcome Back, Admin!</h1>
                <p class="text-muted">Here's what's happening with your store today.</p>
            </div>
        </header>

        <div class="dashboard-content">
            <!-- Stats Cards -->
            <div class="stats-grid mb-4">
                <div class="stats-card primary">
                    <div class="stats-info">
                        <h3>Total Sales</h3>
                        <div class="stats-value">
                            <h4>₱{{ number_format($thisMonthSales, 0) }}</h4>
                            <span class="trend {{ $salesTrend >= 0 ? 'positive' : 'negative' }}">
                                <i class="fas fa-arrow-{{ $salesTrend >= 0 ? 'up' : 'down' }}"></i>
                                {{ number_format(abs($salesTrend), 1) }}%
                            </span>
                        </div>
                        <p class="stats-compare">This Month</p>
                    </div>
                    <div class="stats-chart">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
                <div class="stats-card">
                    <div class="stats-info">
                        <h3>Total Orders</h3>
                        <div class="stats-value">
                            <h4>{{ $thisMonthOrders }}</h4>
                            <span class="trend {{ $ordersTrend >= 0 ? 'positive' : 'negative' }}">
                                <i class="fas fa-arrow-{{ $ordersTrend >= 0 ? 'up' : 'down' }}"></i>
                                {{ number_format(abs($ordersTrend), 1) }}%
                            </span>
                        </div>
                        <p class="stats-compare">This Month</p>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                </div>
                <div class="stats-card">
                    <div class="stats-info">
                        <h3>Active Products</h3>
                        <div class="stats-value">
                            <h4>{{ $activeProducts }}</h4>
                            <span class="trend">
                                <i class="fas fa-plus"></i>
                                +3 New
                            </span>
                        </div>
                        <p class="stats-compare">Across 5 Categories</p>
                    </div>
                    <div class="stats-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                </div>
            </div>

            <!-- Previous Sales Cards -->
            <div class="stats-grid mb-4" style="grid-template-columns: 1fr 1fr;">
                <div class="stats-card">
                    <div class="stats-info">
                        <h3>Total Sales: LAST MONTH</h3>
                        <div class="stats-value">
                            <h4>₱{{ number_format($lastMonthSales, 0) }}</h4>
                        </div>
                        <p class="stats-compare">vs. {{ number_format($thisMonthSales, 0) }} this month</p>
                    </div>
                    <div class="stats-chart-mini">
                        <canvas id="salesAprilChart"></canvas>
                    </div>
                </div>
                <div class="stats-card">
                    <div class="stats-info">
                        <h3>Total Orders: LAST MONTH</h3>
                        <div class="stats-value">
                            <h4>{{ $lastMonthOrders }}</h4>
                            <span class="trend positive">
                                <i class="fas fa-arrow-up"></i>
                                8.3%
                            </span>
                        </div>
                        <p class="stats-compare">vs. {{ $thisMonthOrders }} this month</p>
                    </div>
                    <div class="stats-chart-mini">
                        <canvas id="ordersAprilChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Sales Analytics and Top Selling Products -->
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="analytics-card">
                        <h3>Sales Analytics</h3>
                        <div style="width:100%;max-width:700px;margin:auto;">
                            <canvas id="analyticsChart" style="height:320px;width:100%;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card p-4 mb-4">
                        <h3 class="mb-3">Most Items Sold</h3>
                        <ul class="list-group list-group-flush">
                            @foreach($topProducts as $product)
                                <li class="list-group-item d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset($product->image_path ?? 'assets/images/placeholder.jpg') }}" alt="Product" style="width:36px;height:36px;border-radius:8px;object-fit:cover;margin-right:12px;">
                                        <div>
                                            <div class="fw-semibold">{{ $product->name }}</div>
                                            <small class="text-muted">{{ $product->sold }} sold</small>
                                        </div>
                                    </div>
                                    <span class="text-success fw-semibold">+12%</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Pass PHP data to JS for analytics chart
const analyticsLabels = Array.from({length: {{ count($dailySales) }}}, (_, i) => (i+1).toString());
const analyticsData = @json(array_values($dailySales));

// Main Sales Chart
new Chart(document.getElementById('salesChart'), {
    type: 'line',
    data: {
        labels: analyticsLabels,
        datasets: [{
            data: analyticsData,
            borderColor: '#fff',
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

// Mini April Sales Chart
new Chart(document.getElementById('salesAprilChart'), {
    type: 'line',
    data: {
        labels: ['W1', 'W2', 'W3', 'W4'],
        datasets: [{
            data: [30000, 35000, 32000, 33555],
            borderColor: '#f4005e',
            borderWidth: 2,
            pointRadius: 0,
            tension: 0.4,
            fill: false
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

// Mini April Orders Chart
new Chart(document.getElementById('ordersAprilChart'), {
    type: 'line',
    data: {
        labels: ['W1', 'W2', 'W3', 'W4'],
        datasets: [{
            data: [100, 120, 90, 95],
            borderColor: '#f4005e',
            borderWidth: 2,
            pointRadius: 0,
            tension: 0.4,
            fill: false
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

// Analytics Chart (styled)
new Chart(document.getElementById('analyticsChart'), {
    type: 'line',
    data: {
        labels: analyticsLabels,
        datasets: [{
            data: analyticsData,
            borderColor: '#f4005e',
            backgroundColor: 'rgba(244, 0, 94, 0.1)',
            tension: 0.4,
            fill: true,
            pointRadius: 3,
            pointBackgroundColor: '#f4005e',
            pointHoverRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: { mode: 'index', intersect: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { borderDash: [2, 2], color: '#eee' },
                ticks: { color: '#888', font: { family: 'Montserrat' } }
            },
            x: {
                grid: { display: false },
                ticks: { color: '#888', font: { family: 'Montserrat' } }
            }
        }
    }
});
</script>
@endsection
