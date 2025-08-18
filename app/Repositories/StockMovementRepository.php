<?php

namespace App\Repositories;

use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Collection;

class StockMovementRepository
{
    protected $model;

    public function __construct(StockMovement $model)
    {
        $this->model = $model;
    }

    /**
     * Create a new stock movement record
     */
    public function create(array $data): StockMovement
    {
        return $this->model->create($data);
    }

    /**
     * Get recent stock movements
     */
    public function getRecentMovements(int $limit = 20): Collection
    {
        return $this->model->with('product')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get stock movements by product
     */
    public function getByProduct(int $productId, int $limit = null): Collection
    {
        $query = $this->model->where('product_id', $productId)
            ->orderBy('created_at', 'desc');
        
        if ($limit) {
            $query->limit($limit);
        }
        
        return $query->get();
    }

    /**
     * Get stock movements by type
     */
    public function getByType(string $type, int $limit = null): Collection
    {
        $query = $this->model->with('product')
            ->where('type', $type)
            ->orderBy('created_at', 'desc');
        
        if ($limit) {
            $query->limit($limit);
        }
        
        return $query->get();
    }

    /**
     * Get stock movements by order
     */
    public function getByOrder(int $orderId): Collection
    {
        return $this->model->with('product')
            ->where('order_id', $orderId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get stock movements by date range
     */
    public function getByDateRange(string $startDate, string $endDate): Collection
    {
        return $this->model->with('product')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get stock movements by performer
     */
    public function getByPerformer(string $performer, int $limit = null): Collection
    {
        $query = $this->model->with('product')
            ->where('performed_by', $performer)
            ->orderBy('created_at', 'desc');
        
        if ($limit) {
            $query->limit($limit);
        }
        
        return $query->get();
    }
}
