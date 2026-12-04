<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Stock In (Purchase)</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.stock.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Product</label>
                        <select name="product_id" class="mt-1 border border-gray-300 rounded w-full">
                            <option value="">-- Chunein --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>
                                    {{ $product->name }} ({{ $product->sku }}) - maujooda stock: {{ $product->quantity }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Kitna maal aaya (quantity)</label>
                        <input type="number" min="1" name="quantity" value="{{ old('quantity') }}"
                               class="mt-1 border border-gray-300 rounded w-full">
                        @error('quantity') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Note (optional)</label>
                        <input type="text" name="note" value="{{ old('note') }}"
                               placeholder="jaise: Ali Traders se maal"
                               class="mt-1 border border-gray-300 rounded w-full">
                        @error('note') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button class="px-4 py-2 bg-gray-800 text-white rounded">Stock barhayein</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>