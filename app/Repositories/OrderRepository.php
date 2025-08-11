<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class OrderRepository
{
    protected $model;

    public function __construct(Order $model)
    {
        $this->model = $model;
    }

    /**
     * Get orders with pagination and filters
     */
    public function getFilteredOrders(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with(['customer', 'items']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['customer_email'])) {
            $query->whereHas('customer', function ($q) use ($filters) {
                $q->where('email', 'like', '%' . $filters['customer_email'] . '%');
            });
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Get orders for a specific customer
     */
    public function getCustomerOrders(User $customer): Collection
    {
        return $this->model->where('customer_id', $customer->id)
                          ->with('items')
                          ->orderBy('created_at', 'desc')
                          ->get();
    }

    /**
     * Create a new order
     */
    public function create(array $data): Order
    {
        return $this->model->create($data);
    }

    /**
     * Update order status
     */
    public function updateStatus(Order $order, string $status): bool
    {
        return $order->update(['status' => $status]);
    }

    /**
     * Cancel an order
     */
    public function cancel(Order $order): bool
    {
        if ($order->status === 'pending') {
            return $this->updateStatus($order, 'cancelled');
        }
        return false;
    }

    /**
     * Find order by ID with relationships
     */
    public function findWithItems(int $id): ?Order
    {
        return $this->model->with(['customer', 'items.product'])->find($id);
    }

    /**
     * Get order statistics
     */
    public function getStatistics(): array
    {
        $total = $this->model->count();
        $pending = $this->model->where('status', 'pending')->count();
        $completed = $this->model->where('status', 'completed')->count();
        $cancelled = $this->model->where('status', 'cancelled')->count();
        
        $totalRevenue = $this->model->where('status', 'completed')
                                   ->sum('total_amount');

        return [
            'total_orders' => $total,
            'pending_orders' => $pending,
            'completed_orders' => $completed,
            'cancelled_orders' => $cancelled,
            'total_revenue' => $totalRevenue,
        ];
    }

    /**
     * Get recent orders
     */
    public function getRecentOrders(int $limit = 10): Collection
    {
        return $this->model->with(['customer'])
                          ->orderBy('created_at', 'desc')
                          ->limit($limit)
                          ->get();
    }

    /**
     * Get orders by status
     */
    public function getByStatus(string $status): Collection
    {
        return $this->model->where('status', $status)
                          ->with(['customer', 'items'])
                          ->orderBy('created_at', 'desc')
                          ->get();
    }
}


