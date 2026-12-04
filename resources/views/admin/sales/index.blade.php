<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sales</h2>
            <a href="{{ route('sales.create') }}"
               class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">+ Nayi Sale</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Invoice</th>
                            <th class="py-2">Customer</th>
                            <th class="py-2">Staff</th>
                            <th class="py-2">Items</th>
                            <th class="py-2">Payment</th>
                            <th class="py-2">Total</th>
                            <th class="py-2">Date</th>
                            <th class="py-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sales as $sale)
                            <tr class="border-b">
                                <td class="py-2">{{ $sale->invoice_no }}</td>
                                <td class="py-2">{{ $sale->customer_name ?? 'Walk-in' }}</td>
                                <td class="py-2">{{ $sale->user->name ?? '-' }}</td>
                                <td class="py-2">{{ $sale->items_count }}</td>
                                <td class="py-2 capitalize">{{ $sale->payment_method }}</td>
                                <td class="py-2">{{ number_format($sale->total, 2) }}</td>
                                <td class="py-2">{{ $sale->created_at->format('d M Y, h:i A') }}</td>
                                <td class="py-2">
                                    <a href="{{ route('sales.show', $sale) }}" class="text-blue-600">Dekhein</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-4 text-center text-gray-500">Abhi koi sale nahi hui.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">{{ $sales->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>