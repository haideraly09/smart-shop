<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class SaleController extends Controller
{
    //

     public function create()
    {
        $products = Product::where('quantity', '>', 0)
            ->orderBy('name')
            ->get(['id', 'name', 'sku', 'price', 'quantity']);

        return view('admin.sales.create', compact('products'));
    }
}
