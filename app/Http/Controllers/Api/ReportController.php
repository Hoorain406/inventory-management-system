<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Http\Resources\StockMovementResource;
use App\Models\Product;
use App\Models\StockMovement;

class ReportController extends Controller
{
    // GET /api/reports/low-stock
    public function lowStock()
    {
        $products = Product::with('category')
            ->whereColumn('quantity', '<=', 'low_stock_threshold')
            ->get();

        return ProductResource::collection($products);
    }

    // GET /api/reports/movements?days=30
    public function movementHistory()
    {
        $movements = StockMovement::with(['product', 'user'])
            ->latest()
            ->paginate(20);

        return StockMovementResource::collection($movements);
    }
}
