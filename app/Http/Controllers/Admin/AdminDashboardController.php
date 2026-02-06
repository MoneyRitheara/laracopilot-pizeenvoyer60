<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;

class AdminDashboardController extends Controller
{
    public function index()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        
        $totalProducts = Product::count();
        $activeProducts = Product::where('active', true)->count();
        $lowStockProducts = Product::where('stock', '<=', 10)->count();
        
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total');
        $todayRevenue = Order::where('status', '!=', 'cancelled')
            ->whereDate('created_at', today())
            ->sum('total');
        
        $recentOrders = Order::with('items.product')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        $topProducts = Product::where('active', true)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalProducts',
            'activeProducts',
            'lowStockProducts',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
            'totalRevenue',
            'todayRevenue',
            'recentOrders',
            'topProducts'
        ));
    }
}