<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use Illuminate\Routing\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Setting;
use App\Enums\OrderStatus;
use App\Enums\UserRole;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $totalSales = Order::where('status', OrderStatus::Completed)->sum('total_amount');
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalUsers = User::where('role', UserRole::User)->count();
        
        $lowStockProducts = Product::where('stock_quantity', '<=', Setting::get('low_stock_threshold', 5))
            ->get(['id', 'name', 'stock_quantity']);

        return response()->json([
            'totalSales' => (float) $totalSales,
            'totalOrders' => $totalOrders,
            'totalProducts' => $totalProducts,
            'totalUsers' => $totalUsers,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}
