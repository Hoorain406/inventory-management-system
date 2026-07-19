<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return view('dashboard.admin', [
                'productCount' => Product::count(),
                'lowStockCount' => Product::whereColumn('quantity', '<=', 'low_stock_threshold')->count(),
                'userCount' => User::count(),
                'recentMovements' => StockMovement::with(['product', 'user'])->latest()->take(8)->get(),
            ]);
        }

        if ($user->isStaff()) {
            return view('dashboard.staff', [
                'productCount' => Product::count(),
                'lowStockCount' => Product::whereColumn('quantity', '<=', 'low_stock_threshold')->count(),
                'recentMovements' => StockMovement::with(['product', 'user'])
                    ->where('user_id', $user->id)
                    ->latest()
                    ->take(8)
                    ->get(),
            ]);
        }

        return view('dashboard.customer', [
            'productCount' => Product::count(),
            'featuredProducts' => Product::with('category')->where('quantity', '>', 0)->latest()->take(6)->get(),
        ]);
    }
}
