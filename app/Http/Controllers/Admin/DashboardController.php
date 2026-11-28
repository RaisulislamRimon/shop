<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products' => Product::count(),
            'categories' => Category::count(),
            'orders' => Order::count(),
            'revenue' => (float) Order::query()
                ->where('status', '!=', Order::STATUS_CANCELLED)
                ->sum('total'),
        ];

        $recentOrders = Order::query()
            ->withCount('items')
            ->latest()
            ->take(5)
            ->get();

        $lowStock = Product::query()
            ->active()
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStock'));
    }
}
