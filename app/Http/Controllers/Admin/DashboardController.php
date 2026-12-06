<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;
use App\Mail\LowStockReport;
use Illuminate\Support\Facades\Mail;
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

    // Pichle 7 din ki sales (din ke hisab se)
$salesByDay = Sale::selectRaw('DATE(created_at) as day, SUM(total) as total')
    ->where('created_at', '>=', now()->subDays(6)->startOfDay())
    ->groupBy('day')
    ->pluck('total', 'day');

$labels = [];
$values = [];
for ($i = 6; $i >= 0; $i--) {
    $date = now()->subDays($i)->toDateString();
    $labels[] = now()->subDays($i)->format('d M');
    $values[] = (float) ($salesByDay[$date] ?? 0);
}

// Top 5 products (bechi hui quantity ke hisab se)
$topProducts = SaleItem::select('product_id', DB::raw('SUM(quantity) as sold'))
    ->with('product:id,name')
    ->groupBy('product_id')
    ->orderByDesc('sold')
    ->limit(5)
    ->get();

$topLabels = $topProducts->map(fn ($item) => $item->product->name ?? 'Deleted')->all();
$topValues = $topProducts->pluck('sold')->map(fn ($v) => (int) $v)->all();
$lowStockProducts = Product::lowStock()
    ->with('supplier:id,name')
    ->orderBy('quantity')
    ->limit(8)
    ->get(['id', 'name', 'sku', 'quantity', 'low_stock_limit', 'supplier_id']);

   return view('admin.dashboard', compact(
    'todaySales', 'monthSales', 'totalProducts', 'lowStockCount',
    'labels', 'values', 'topLabels', 'topValues',
    'lowStockProducts'
));


}
public function sendLowStockEmail(Request $request)
{
    $products = Product::lowStock()->with('supplier:id,name')->orderBy('quantity')->get();

    if ($products->isEmpty()) {
        return back()->with('success', 'Koi low stock product nahi, email nahi bheji.');
    }

    Mail::to($request->user()->email)->send(new LowStockReport($products));

    return back()->with('success', 'Low stock email bhej di gayi.');
}
}
