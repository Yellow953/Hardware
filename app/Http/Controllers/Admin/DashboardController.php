<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_revenue' => Order::sum('total'),
            'total_products' => Product::count(),
            'active_products' => Product::active()->count(),
            'total_customers' => User::where('is_admin', false)->count(),
        ];

        $recentOrders = Order::with('items')
            ->latest()
            ->take(8)
            ->get();

        $topProducts = Product::orderByDesc('reviews')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'topProducts'));
    }
}
