<?php

namespace App\Services;

use App\Enums\Status;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\User;

class DashboardService
{
    /**
     * Get the dashboard summary statistics.
     *
     * @return array{users: int, active_users: int, products: int, categories: int, low_stock: int}
     */
    public function stats(): array
    {
        return [
            'users' => User::count(),
            'active_users' => User::where('status', Status::Active)->count(),
            'products' => Product::count(),
            'categories' => Category::count(),
            'low_stock' => Inventory::whereColumn('stock', '<=', 'stock_min')->count(),
        ];
    }
}
