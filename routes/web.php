<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SaleController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\AiController;
    use App\Http\Controllers\Admin\ChatController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


        Route::middleware('auth')->group(function () {
    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::get('stock', [StockController::class, 'index'])->name('stock.index');

    Route::resource('staff', StaffController::class)
    ->except('show')
    ->parameters(['staff' => 'staff']);

    Route::post('/dashboard/low-stock-email', [DashboardController::class, 'sendLowStockEmail'])->name('dashboard.low-stock-email');



});
    });

    Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', CategoryController::class)->except('show');
          Route::resource('brands', BrandController::class)->except('show');

          Route::resource('suppliers', SupplierController::class)->except('show');
          Route::resource('products', ProductController::class)->except('show');

          Route::get('stock/create', [StockController::class, 'create'])->name('stock.create');
Route::post('stock', [StockController::class, 'store'])->name('stock.store');

Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');


Route::post('ai/description', [AiController::class, 'description'])
    ->middleware('throttle:ai')
    ->name('ai.description');

Route::post('ai/category', [AiController::class, 'category'])
    ->middleware('throttle:ai')
    ->name('ai.category');

Route::post('chat', [ChatController::class, 'ask'])
    ->middleware('throttle:ai')
    ->name('chat.ask');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');

          
    });

    Route::middleware('auth')->group(function () {
    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
    Route::middleware('auth')->group(function () {
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
    Route::get('/sales/{sale}/invoice', [SaleController::class, 'invoice'])->name('sales.invoice');
});
});
 

  

require __DIR__.'/auth.php';
