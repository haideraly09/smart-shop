<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nayi Sale</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded text-sm">
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('sales.store') }}" id="sale-form">
                    @csrf

                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Customer ka naam (optional)</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                                   class="mt-1 border border-gray-300 rounded w-full">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Payment</label>
                            <select name="payment_method" class="mt-1 border border-gray-300 rounded w-full">
                                <option value="cash">Cash</option>
                                <option value="card">Card</option>
                                <option value="online">Online</option>
                            </select>
                        </div>
                    </div>

                    <table class="w-full text-left text-sm mb-2">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">Product</th>
                                <th class="py-2 w-28">Quantity</th>
                                <th class="py-2 w-32">Price</th>
                                <th class="py-2 w-32">Subtotal</th>
                                <th class="py-2 w-16"></th>
                            </tr>
                        </thead>
                        <tbody id="rows"></tbody>
                    </table>

                    <button type="button" id="add-row" class="text-blue-600 text-sm mb-4">+ Product add karein</button>

                    <div class="text-right text-lg font-semibold mb-4">
                        Total: <span id="grand-total">0.00</span>
                    </div>

                    <button class="px-4 py-2 bg-gray-800 text-white rounded">Sale save karein</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const products = @json($products);
        const rows = document.getElementById('rows');
        let index = 0;

        function options() {
            return '<option value="">-- Chunein --</option>' + products.map(p =>
                `<option value="${p.id}" data-price="${p.price}" data-stock="${p.quantity}">
                    ${p.name} (${p.sku}) - stock: ${p.quantity}
                </option>`).join('');
        }

        function addRow() {
            const i = index++;
            const tr = document.createElement('tr');
            tr.className = 'border-b';
            tr.innerHTML = `
                <td class="py-2 pr-2">
                    <select name="items[${i}][product_id]" class="border border-gray-300 rounded w-full product">
                        ${options()}
                    </select>
                </td>
                <td class="py-2 pr-2">
                    <input type="number" min="1" value="1" name="items[${i}][quantity]"
                           class="border border-gray-300 rounded w-full qty">
                </td>
                <td class="py-2 price">0.00</td>
                <td class="py-2 subtotal">0.00</td>
                <td class="py-2"><button type="button" class="text-red-600 remove">X</button></td>`;
            rows.appendChild(tr);
        }

        function recalc() {
            let total = 0;
            rows.querySelectorAll('tr').forEach(tr => {
                const opt = tr.querySelector('.product').selectedOptions[0];
                const price = parseFloat(opt?.dataset.price || 0);
                const stock = parseInt(opt?.dataset.stock || 0);
                const qtyInput = tr.querySelector('.qty');
                if (stock && parseInt(qtyInput.value) > stock) qtyInput.value = stock;
                const qty = parseInt(qtyInput.value || 0);
                const sub = price * qty;
                tr.querySelector('.price').textContent = price.toFixed(2);
                tr.querySelector('.subtotal').textContent = sub.toFixed(2);
                total += sub;
            });
            document.getElementById('grand-total').textContent = total.toFixed(2);
        }

        document.getElementById('add-row').addEventListener('click', () => { addRow(); recalc(); });
        rows.addEventListener('input', recalc);
        rows.addEventListener('change', recalc);
        rows.addEventListener('click', e => {
            if (e.target.classList.contains('remove')) { e.target.closest('tr').remove(); recalc(); }
        });

        addRow();
    </script>
</x-app-layout>