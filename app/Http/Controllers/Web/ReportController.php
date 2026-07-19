<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ReportController extends Controller
{
    public function lowStock()
    {
        $products = Product::with('category')
            ->whereColumn('quantity', '<=', 'low_stock_threshold')
            ->orderBy('quantity')
            ->get();

        return view('reports.low-stock', compact('products'));
    }
}
