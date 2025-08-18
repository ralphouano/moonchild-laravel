<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportController extends Controller
{
    /**
     * Export reports data to CSV.
     * Supported type query param: summary
     */
    public function export(Request $request, DashboardService $dashboardService): StreamedResponse
    {
        $type = $request->query('type', 'summary');

        switch ($type) {
            case 'summary':
            default:
                return $this->exportSummaryCsv($dashboardService);
        }
    }

    private function exportSummaryCsv(DashboardService $dashboardService): StreamedResponse
    {
        $reports = $dashboardService->getReportsData();

        $filename = 'reports-summary-' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache',
        ];

        $callback = function () use ($reports) {
            $handle = fopen('php://output', 'w');

            // CSV header
            fputcsv($handle, ['Metric', 'Value']);

            $sales = $reports['sales'] ?? [];
            $inventory = $reports['inventory'] ?? [];
            $orders = $reports['orders'] ?? [];

            fputcsv($handle, ['This Month Sales', (string)($sales['current_month'] ?? 0)]);
            fputcsv($handle, ['This Month Orders', (string)($orders['current_month'] ?? 0)]);
            fputcsv($handle, ['Active Products', (string)($inventory['active_products'] ?? 0)]);
            fputcsv($handle, ['Low Stock Items', (string)($inventory['low_stock_count'] ?? 0)]);

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}


