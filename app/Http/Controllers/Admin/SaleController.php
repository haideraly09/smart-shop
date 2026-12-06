<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

use App\Http\Requests\StoreSaleRequest;
use App\Models\Sale;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Barryvdh\DomPDF\Facade\Pdf;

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

    public function store(StoreSaleRequest $request)
{
    $data = $request->validated();

    $sale = DB::transaction(function () use ($data, $request) {

        $sale = Sale::create([
            'invoice_no'     => 'TEMP',
            'user_id'        => $request->user()->id,
            'customer_name'  => $data['customer_name'] ?? null,
            'payment_method' => $data['payment_method'],
            'total'          => 0,
        ]);

        $total = 0;

        foreach ($data['items'] as $i => $item) {
            // row lock: dusra transaction is product par wait karega
            $product = Product::lockForUpdate()->findOrFail($item['product_id']);

            if ($product->quantity < $item['quantity']) {
                throw ValidationException::withMessages([
                    "items.$i.quantity" => "{$product->name}: sirf {$product->quantity} stock hai.",
                ]);
            }

            // price hamesha database se, form se nahi
            $price = $product->price;

            $sale->items()->create([
                'product_id' => $product->id,
                'quantity'   => $item['quantity'],
                'price'      => $price,
            ]);

            $product->decrement('quantity', $item['quantity']);

            StockMovement::create([
                'product_id' => $product->id,
                'user_id'    => $request->user()->id,
                'type'       => 'out',
                'quantity'   => $item['quantity'],
                'note'       => 'Sale',
            ]);

            $total += $price * $item['quantity'];
        }

        $sale->update([
            'invoice_no' => 'INV-' . str_pad($sale->id, 4, '0', STR_PAD_LEFT),
            'total'      => $total,
        ]);

        return $sale;
    });

    return redirect()->route('sales.show', $sale)
        ->with('success', 'Sale ho gayi: ' . $sale->invoice_no);
}

public function index()
{
    $sales = Sale::with('user')
        ->withCount('items')
        ->latest()
        ->paginate(10);

    return view('admin.sales.index', compact('sales'));
}

public function show(Sale $sale)
{
    $sale->load(['user', 'items.product']);

    return view('admin.sales.show', compact('sale'));
}
public function invoice(Sale $sale)
{
    $sale->load(['user', 'items.product']);

    $pdf = Pdf::loadView('admin.sales.invoice', compact('sale'));

    return $pdf->download($sale->invoice_no . '.pdf');
}
}
