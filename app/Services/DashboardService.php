<?php

namespace App\Services;

use App\Repositories\DashboardRepository;
use App\Repositories\MessageRepository;
use Illuminate\Support\Facades\Log;

class DashboardService
{
    protected $dashboardRepository;
    protected $messageRepository;

    public function __construct(DashboardRepository $dashboardRepository, MessageRepository $messageRepository)
    {
        $this->dashboardRepository = $dashboardRepository;
        $this->messageRepository = $messageRepository;
    }

    /**
     * Get comprehensive dashboard data
     */
    public function getDashboardData(): array
    {
        try {
            // Overview Section - Key Metrics
            $thisMonthSales = $this->dashboardRepository->getCurrentMonthSales();
            $thisMonthOrders = $this->dashboardRepository->getCurrentMonthOrders();
            $activeProducts = $this->dashboardRepository->getActiveProductsCount();
            $totalCategories = $this->dashboardRepository->getTotalCategoriesCount();
            $lowStockCount = $this->dashboardRepository->getLowStockCount();
            
            // Last month metrics for comparison
            $lastMonthSales = $this->dashboardRepository->getLastMonthSales();
            $lastMonthOrders = $this->dashboardRepository->getLastMonthOrders();
            
            // Calculate trends
            $salesTrend = $this->dashboardRepository->calculateSalesTrend();
            $ordersTrend = $this->dashboardRepository->calculateOrdersTrend();
            
            // Recent Activity Section
            $recentOrders = $this->dashboardRepository->getRecentOrders();
            $recentInquiries = $this->messageRepository->getRecentCustomerInquiries();
            
            // Top Performers Section
            $topProducts = $this->dashboardRepository->getTopProducts();
            
            // Sales Trend Chart - Last 7 days
            $dailySales = $this->dashboardRepository->getDailySales();
            
            // Low stock products for quick access
            $lowStockProducts = $this->dashboardRepository->getLowStockProducts();
            
            $data = [
                'overview' => [
                    'thisMonthSales' => $thisMonthSales,
                    'thisMonthOrders' => $thisMonthOrders,
                    'activeProducts' => $activeProducts,
                    'totalCategories' => $totalCategories,
                    'lowStockCount' => $lowStockCount,
                    'salesTrend' => $salesTrend,
                    'ordersTrend' => $ordersTrend,
                ],
                'recentActivity' => [
                    'orders' => $recentOrders,
                    'inquiries' => $recentInquiries,
                ],
                'topPerformers' => $topProducts,
                'salesTrend' => $dailySales,
                'lowStockProducts' => $lowStockProducts,
            ];

            // Debug: Log the data structure
            Log::info('Dashboard data structure:', $data);
            
            return $data;
            
        } catch (\Exception $e) {
            Log::error('Dashboard data generation failed: ' . $e->getMessage());
            return [
                'overview' => [
                    'thisMonthSales' => 0,
                    'thisMonthOrders' => 0,
                    'activeProducts' => 0,
                    'totalCategories' => 0,
                    'lowStockCount' => 0,
                    'salesTrend' => 0,
                    'ordersTrend' => 0,
                ],
                'recentActivity' => [
                    'orders' => collect(),
                    'inquiries' => collect(),
                ],
                'topPerformers' => collect(),
                'salesTrend' => [],
                'lowStockProducts' => collect(),
                'error' => 'Failed to load dashboard data'
            ];
        }
    }

    /**
     * Get sales analytics
     */
    public function getSalesAnalytics(): array
    {
        try {
            $currentMonthSales = $this->dashboardRepository->getCurrentMonthSales();
            $lastMonthSales = $this->dashboardRepository->getLastMonthSales();
            $salesTrend = $this->dashboardRepository->calculateSalesTrend();
            
            return [
                'success' => true,
                'current_month' => $currentMonthSales,
                'last_month' => $lastMonthSales,
                'trend' => $salesTrend,
                'daily_sales' => $this->dashboardRepository->getDailySales()
            ];
        } catch (\Exception $e) {
            Log::error('Sales analytics failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to load sales analytics',
                'status' => 500
            ];
        }
    }

    /**
     * Get inventory overview
     */
    public function getInventoryOverview(): array
    {
        try {
            $activeProducts = $this->dashboardRepository->getActiveProductsCount();
            $totalCategories = $this->dashboardRepository->getTotalCategoriesCount();
            $lowStockCount = $this->dashboardRepository->getLowStockCount();
            $lowStockProducts = $this->dashboardRepository->getLowStockProducts();
            
            return [
                'success' => true,
                'active_products' => $activeProducts,
                'total_categories' => $totalCategories,
                'low_stock_count' => $lowStockCount,
                'low_stock_products' => $lowStockProducts
            ];
        } catch (\Exception $e) {
            Log::error('Inventory overview failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to load inventory overview',
                'status' => 500
            ];
        }
    }

    /**
     * Get order statistics
     */
    public function getOrderStatistics(): array
    {
        try {
            $currentMonthOrders = $this->dashboardRepository->getCurrentMonthOrders();
            $lastMonthOrders = $this->dashboardRepository->getLastMonthOrders();
            $ordersTrend = $this->dashboardRepository->calculateOrdersTrend();
            $recentOrders = $this->dashboardRepository->getRecentOrders();
            
            return [
                'success' => true,
                'current_month' => $currentMonthOrders,
                'last_month' => $lastMonthOrders,
                'trend' => $ordersTrend,
                'recent_orders' => $recentOrders
            ];
        } catch (\Exception $e) {
            Log::error('Order statistics failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to load order statistics',
                'status' => 500
            ];
        }
    }

    /**
     * Get top performing products
     */
    public function getTopPerformingProducts(int $limit = 3): array
    {
        try {
            $topProducts = $this->dashboardRepository->getTopProducts($limit);
            
            return [
                'success' => true,
                'top_products' => $topProducts
            ];
        } catch (\Exception $e) {
            Log::error('Top products failed: ' . $e->getMessage());
            return [
                'success' => false,
                'top_products' => collect(),
                'message' => 'Failed to load top products'
            ];
        }
    }

    /**
     * Get recent activity summary
     */
    public function getRecentActivitySummary(): array
    {
        try {
            $recentOrders = $this->dashboardRepository->getRecentOrders(5);
            $recentInquiries = $this->messageRepository->getRecentCustomerInquiries(3);
            
            return [
                'success' => true,
                'recent_orders' => $recentOrders,
                'recent_inquiries' => $recentInquiries
            ];
        } catch (\Exception $e) {
            Log::error('Recent activity failed: ' . $e->getMessage());
            return [
                'success' => false,
                'recent_orders' => collect(),
                'recent_inquiries' => collect(),
                'message' => 'Failed to load recent activity'
            ];
        }
    }

    /**
     * Get reports data for main reports page
     */
    public function getReportsData(): array
    {
        try {
            $salesData = $this->getSalesAnalytics();
            $inventoryData = $this->getInventoryOverview();
            $orderData = $this->getOrderStatistics();
            
            // Debug: Log the data structure
            Log::info('Reports data structure:', [
                'sales' => $salesData,
                'inventory' => $inventoryData,
                'orders' => $orderData
            ]);
            
            return [
                'sales' => $salesData,
                'inventory' => $inventoryData,
                'orders' => $orderData,
                'success' => true
            ];
        } catch (\Exception $e) {
            Log::error('Reports data failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return [
                'success' => false,
                'message' => 'Failed to load reports data'
            ];
        }
    }

    /**
     * Get detailed sales report data
     */
    public function getSalesReportData(): array
    {
        try {
            $currentMonthSales = $this->dashboardRepository->getCurrentMonthSales();
            $lastMonthSales = $this->dashboardRepository->getLastMonthSales();
            $salesTrend = $this->dashboardRepository->calculateSalesTrend();
            $dailySales = $this->dashboardRepository->getDailySales();
            $topProducts = $this->dashboardRepository->getTopProducts(10);
            
            return [
                'success' => true,
                'current_month' => $currentMonthSales,
                'last_month' => $lastMonthSales,
                'trend' => $salesTrend,
                'daily_sales' => $dailySales,
                'top_products' => $topProducts
            ];
        } catch (\Exception $e) {
            Log::error('Sales report failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to load sales report'
            ];
        }
    }

    /**
     * Get detailed inventory report data
     */
    public function getInventoryReportData(): array
    {
        try {
            $activeProducts = $this->dashboardRepository->getActiveProductsCount();
            $totalCategories = $this->dashboardRepository->getTotalCategoriesCount();
            $lowStockCount = $this->dashboardRepository->getLowStockCount();
            $lowStockProducts = $this->dashboardRepository->getLowStockProducts();
            
            return [
                'success' => true,
                'active_products' => $activeProducts,
                'total_categories' => $totalCategories,
                'low_stock_count' => $lowStockCount,
                'low_stock_products' => $lowStockProducts
            ];
        } catch (\Exception $e) {
            Log::error('Inventory report failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to load inventory report'
            ];
        }
    }
}
