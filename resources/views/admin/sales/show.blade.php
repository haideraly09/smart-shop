<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Invoice {{ $sale->invoice_no }}
            </h2>
            <a href="{{ route('sales.index') }}" class="text-gray-600 text-sm">Wapas sales list</a>
            <a href="{{ route('sales.invoice', $sale) }}"
   class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Invoice download</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="grid grid-cols-2 gap-4 text-sm mb-6">
                    <div>
                        <p><span class="text-gray-500">Customer:</span> {{ $sale->customer_name ?? 'Walk-in' }}</p>
                        <p><span class="text-gray-500">Payment:</span> <span class="capitalize">{{ $sale->payment_method }}</span></p>
                    </div>
                    <div class="text-right">
                        <p><span class="text-gray-500">Staff:</span> {{ $sale->user->name ?? '-' }}</p>
                        <p><span class="text-gray-500">Date:</span> {{ $sale->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                </div>

                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Product</th>
                            <th class="py-2">SKU</th>
                            <th class="py-2">Qty</th>
                            <th class="py-2">Price</th>
                            <th class="py-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sale->items as $item)
                            <tr class="border-b">
                                <td class="py-2">{{ $item->product->name }}</td>
                                <td class="py-2">{{ $item->product->sku }}</td>
                                <td class="py-2">{{ $item->quantity }}</td>
                                <td class="py-2">{{ number_format($item->price, 2) }}</td>
                                <td class="py-2 text-right">{{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="py-3 text-right font-semibold">Total</td>
                            <td class="py-3 text-right font-semibold">{{ number_format($sale->total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>