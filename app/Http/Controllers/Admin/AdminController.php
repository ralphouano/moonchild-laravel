<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function index()
    {
        return $this->dashboard();
    }

    public function dashboard()
    {
        $data = $this->dashboardService->getDashboardData();
        
        return view('admin.dashboard', $data);
    }

    public function reports()
    {
        \Log::info('AdminController::reports() method called');
        
        $data = $this->dashboardService->getReportsData();
        
        \Log::info('Reports data retrieved', ['data' => $data]);
        
        return view('admin.reports.index', $data);
    }

    public function salesReport()
    {
        $data = $this->dashboardService->getSalesReportData();
        
        return view('admin.reports.sales', $data);
    }

    public function inventoryReport()
    {
        $data = $this->dashboardService->getInventoryReportData();
        
        return view('admin.reports.inventory', $data);
    }
}
