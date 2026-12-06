<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;

class DashboardController extends Controller
{
     public function index()
{
    $todaySales = Sale::whereDate('created_at', today())->sum('total');

    $monthSales = Sale::whereYear('created_at', now()->year)
        ->whereMonth('created_at', now()->month)
        ->sum('total');

    $totalProducts = Product::count();

    $lowStockCount = Product::lowStock()->count();

    return view('admin.dashboard', compact(
        'todaySales', 'monthSales', 'totalProducts', 'lowStockCount'
    ));
}
}
