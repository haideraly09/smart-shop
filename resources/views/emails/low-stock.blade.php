<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; font-size: 14px; color: #222;">
    <h2>Low stock report</h2>
    <p>Neeche diye gaye {{ $products->count() }} products ka stock limit se kam hai:</p>

    <table cellpadding="6" cellspacing="0" border="1" style="border-collapse: collapse;">
        <thead>
            <tr style="background: #f3f4f6;">
                <th align="left">Product</th>
                <th align="left">SKU</th>
                <th>Stock</th>
                <th>Limit</th>
                <th align="left">Supplier</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $p)
                <tr>
                    <td>{{ $p->name }}</td>
                    <td>{{ $p->sku }}</td>
                    <td align="center" style="color: #dc2626;"><strong>{{ $p->quantity }}</strong></td>
                    <td align="center">{{ $p->low_stock_limit }}</td>
                    <td>{{ $p->supplier->name ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>Smart Shop Manager</p>
</body>
</html>