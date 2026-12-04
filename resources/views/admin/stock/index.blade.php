<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Stock Movements</h2>
            <a href="{{ route('admin.stock.create') }}"
               class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">+ Stock In</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <form method="GET" action="{{ route('admin.stock.index') }}" class="mb-4 flex gap-2 items-center">
                <select name="type" class="border border-gray-300 rounded">
                    <option value="">Sab types</option>
                    <option value="in" @selected($type === 'in')>In (purchase)</option>
                    <option value="out" @selected($type === 'out')>Out (sale)</option>
                    <option value="adjust" @selected($type === 'adjust')>Adjust</option>
                </select>
                <button class="px-4 py-2 bg-gray-800 text-white rounded">Filter</button>
                @if ($type)
                    <a href="{{ route('admin.stock.index') }}" class="px-4 py-2 text-gray-600">Clear</a>
                @endif
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2">Date</th>
                            <th class="py-2">Product</th>
                            <th class="py-2">Type</th>
                            <th class="py-2">Quantity</th>
                            <th class="py-2">Kis ne</th>
                            <th class="py-2">Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($movements as $m)
                            <tr class="border-b">
                                <td class="py-2">{{ $m->created_at->format('d M Y, h:i A') }}</td>
                                <td class="py-2">{{ $m->product->name ?? '-' }}</td>
                                <td class="py-2">
                                    @if ($m->type === 'in')
                                        <span class="px-2 py-0.5 text-xs bg-green-100 text-green-800 rounded">In</span>
                                    @elseif ($m->type === 'out')
                                        <span class="px-2 py-0.5 text-xs bg-red-100 text-red-800 rounded">Out</span>
                                    @else
                                        <span class="px-2 py-0.5 text-xs bg-yellow-100 text-yellow-800 rounded">Adjust</span>
                                    @endif
                                </td>
                                <td class="py-2">{{ $m->quantity }}</td>
                                <td class="py-2">{{ $m->user->name ?? '-' }}</td>
                                <td class="py-2">{{ $m->note ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-4 text-center text-gray-500">
                                    Koi movement nahi mili.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">{{ $movements->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>