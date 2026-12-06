<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $sale->invoice_no }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h1 { font-size: 20px; margin: 0; }
        .muted { color: #777; }
        .row { width: 100%; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 6px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #f3f4f6; }
        .right { text-align: right; }
        .total { font-size: 14px; font-weight: bold; }
    </style>
</head>
<body>
    <table class="row">
        <tr>
            <td style="border: none;">
                <h1>Smart Shop Manager</h1>
                <p class="muted">Invoice</p>
            </td>
            <td style="border: none;" class="right">
                <strong>{{ $sale->invoice_no }}</strong><br>
                {{ $sale->created_at->format('d M Y, h:i A') }}
            </td>
        </tr>
    </table>

    <p>
        <strong>Customer:</strong> {{ $sale->customer_name ?? 'Walk-in' }}<br>
        <strong>Payment:</strong> {{ ucfirst($sale->payment_method) }}<br>
        <strong>Staff:</strong> {{ $sale->user->name ?? '-' }}
    </p>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>SKU</th>
                <th class="right">Qty</th>
                <th class="right">Price</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sale->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->product->sku }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">{{ number_format($item->price, 2) }}</td>
                    <td class="right">{{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="right total">Total</td>
                <td class="right total">{{ number_format($sale->total, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <p class="muted" style="margin-top: 30px;">Shukriya! Dobara tashreef layein.</p>
</body>
</html>