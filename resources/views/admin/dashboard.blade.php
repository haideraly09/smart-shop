<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
@endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Aaj ki sale</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-1">{{ number_format($todaySales, 2) }}</p>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Is mahine ki sale</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-1">{{ number_format($monthSales, 2) }}</p>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p class="text-sm text-gray-500">Total products</p>
                    <p class="text-2xl font-semibold text-gray-900 mt-1">{{ $totalProducts }}</p>
                </div>

                <a href="{{ route('admin.products.index', ['low_stock' => 1]) }}"
                   class="bg-white shadow-sm sm:rounded-lg p-6 block hover:bg-red-50">
                    <p class="text-sm text-gray-500">Low stock</p>
                    <p class="text-2xl font-semibold text-red-600 mt-1">{{ $lowStockCount }}</p>
                </a>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Pichle 7 din ki sales</h3>
                    <canvas id="salesChart" height="120"></canvas>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Top 5 products (bechi hui quantity)</h3>
                    <canvas id="topChart" height="120"></canvas>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 mt-4">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="text-sm font-medium text-gray-700">Low stock products</h3>
                    <a href="{{ route('admin.products.index', ['low_stock' => 1]) }}"
                       class="text-sm text-blue-600">Sab dekhein</a>
                       <form method="POST" action="{{ route('admin.dashboard.low-stock-email') }}">
    @csrf
    <button class="text-sm text-blue-600">Email bhejein</button>
</form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">Product</th>
                                <th class="py-2">SKU</th>
                                <th class="py-2">Stock</th>
                                <th class="py-2">Limit</th>
                                <th class="py-2">Supplier</th>
                                <th class="py-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lowStockProducts as $p)
                                <tr class="border-b">
                                    <td class="py-2">{{ $p->name }}</td>
                                    <td class="py-2">{{ $p->sku }}</td>
                                    <td class="py-2 text-red-600 font-semibold">{{ $p->quantity }}</td>
                                    <td class="py-2">{{ $p->low_stock_limit }}</td>
                                    <td class="py-2">{{ $p->supplier->name ?? '-' }}</td>
                                    <td class="py-2">
                                        <a href="{{ route('admin.stock.create') }}" class="text-blue-600">Stock In</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-center text-gray-500">
                                        Sab products ka stock theek hai.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Sales',
                    data: @json($values),
                    borderColor: '#1f2937',
                    backgroundColor: 'rgba(31, 41, 55, 0.1)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });

        new Chart(document.getElementById('topChart'), {
            type: 'bar',
            data: {
                labels: @json($topLabels),
                datasets: [{
                    label: 'Bechi hui quantity',
                    data: @json($topValues),
                    backgroundColor: '#374151'
                }]
            },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
    </script>
</x-app-layout>