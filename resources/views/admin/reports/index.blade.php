<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sales Report</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <form method="GET" action="{{ route('admin.reports.index') }}"
                  class="mb-4 flex flex-wrap gap-3 items-end">
                <div>
                    <label class="block text-sm text-gray-700">Se</label>
                    <input type="date" name="from" value="{{ $from }}" class="border border-gray-300 rounded">
                </div>
                <div>
                    <label class="block text-sm text-gray-700">Tak</label>
                    <input type="date" name="to" value="{{ $to }}" class="border border-gray-300 rounded">
                </div>
                <button class="px-4 py-2 bg-gray-800 text-white rounded">Report dekhein</button>
                <a href="{{ route('admin.reports.export', ['from' => $from, 'to' => $to]) }}"
                   class="px-4 py-2 border border-gray-300 rounded text-gray-700">CSV download</a>
            </form>

            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded text-sm">
                    @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Total sales</p>
                    <p class="text-2xl font-semibold mt-1">{{ number_format($totalSales, 2) }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Invoices</p>
                    <p class="text-2xl font-semibold mt-1">{{ $salesCount }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Payment ke hisab se</p>
                    @forelse ($byPayment as $row)
                        <p class="text-sm mt-1 capitalize">
                            {{ $row->payment_method }}: {{ number_format($row->total, 2) }} ({{ $row->cnt }})
                        </p>
                    @empty
                        <p class="text-sm text-gray-400 mt-1">-</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Invoice</th>
                            <th class="py-2">Date</th>
                            <th class="py-2">Customer</th>
                            <th class="py-2">Staff</th>
                            <th class="py-2">Items</th>
                            <th class="py-2">Payment</th>
                            <th class="py-2 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sales as $sale)
                            <tr class="border-b">
                                <td class="py-2">
                                    <a href="{{ route('sales.show', $sale) }}" class="text-blue-600">{{ $sale->invoice_no }}</a>
                                </td>
                                <td class="py-2">{{ $sale->created_at->format('d M Y, h:i A') }}</td>
                                <td class="py-2">{{ $sale->customer_name ?? 'Walk-in' }}</td>
                                <td class="py-2">{{ $sale->user->name ?? '-' }}</td>
                                <td class="py-2">{{ $sale->items_count }}</td>
                                <td class="py-2 capitalize">{{ $sale->payment_method }}</td>
                                <td class="py-2 text-right">{{ number_format($sale->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-4 text-center text-gray-500">
                                    Is date range mein koi sale nahi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">{{ $sales->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>