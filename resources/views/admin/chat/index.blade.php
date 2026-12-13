<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Inventory Assistant</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <p class="text-sm text-gray-500 mb-3">
                    Poochh sakte hain: "kaunsa stock kam hai?", "kya khatam ho gaya?",
                    "is hafte top product kaunsa?", "aaj ki sale kitni hui?"
                </p>

                <div id="log" class="space-y-3 mb-4 max-h-96 overflow-y-auto"></div>

                <div class="flex gap-2">
                    <input type="text" id="msg" maxlength="300"
                           placeholder="Apna sawal likhein..."
                           class="border border-gray-300 rounded w-full">
                    <button id="send" class="px-4 py-2 bg-gray-800 text-white rounded">Poochhein</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const log = document.getElementById('log');
        const msg = document.getElementById('msg');
        const send = document.getElementById('send');

        function add(text, who) {
            const d = document.createElement('div');
            d.className = who === 'me'
                ? 'text-right'
                : 'text-left';
            const b = document.createElement('div');
            b.className = 'inline-block px-3 py-2 rounded text-sm whitespace-pre-wrap '
                + (who === 'me' ? 'bg-gray-800 text-white' : 'bg-gray-100 text-gray-900');
            b.textContent = text;            // textContent: HTML nahi, XSS se bachat
            d.appendChild(b);
            log.appendChild(d);
            log.scrollTop = log.scrollHeight;
            return b;
        }

        async function ask() {
            const text = msg.value.trim();
            if (!text) return;

            add(text, 'me');
            msg.value = '';
            send.disabled = true;
            const waiting = add('Soch raha hai...', 'ai');

            try {
                const res = await fetch('{{ route('admin.chat.ask') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    },
                    body: JSON.stringify({ message: text }),
                });
                const data = await res.json();
                waiting.textContent = res.ok
                    ? data.answer
                    : (data.message || 'Kuch masla aaya, dobara try karein.');
            } catch (e) {
                waiting.textContent = 'Network ka masla, dobara try karein.';
            } finally {
                send.disabled = false;
                msg.focus();
            }
        }

        send.addEventListener('click', ask);
        msg.addEventListener('keydown', e => { if (e.key === 'Enter') ask(); });
    </script>
</x-app-layout>