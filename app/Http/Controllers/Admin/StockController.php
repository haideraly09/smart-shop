<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStockInRequest;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function create()
    {
        $products = Product::orderBy('name')->get(['id', 'name', 'sku', 'quantity']);

        return view('admin.stock.create', compact('products'));
    }

    public function store(StoreStockInRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);

            $product->increment('quantity', $data['quantity']);

            StockMovement::create([
                'product_id' => $product->id,
                'user_id'    => $request->user()->id,
                'type'       => 'in',
                'quantity'   => $data['quantity'],
                'note'       => $data['note'] ?? 'Purchase',
            ]);
        });

        return redirect()->route('admin.stock.create')
            ->with('success', 'Stock barh gaya.');
    }
}