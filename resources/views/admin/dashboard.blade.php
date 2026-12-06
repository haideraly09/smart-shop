<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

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
        </div>
    </div>
</x-app-layout>