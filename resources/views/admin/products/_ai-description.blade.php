<button type="button" id="ai-generate"
        class="text-sm text-blue-600 hover:underline">
    ✨ AI se description likhwayein
</button>
<span id="ai-status" class="text-xs text-gray-500 ml-2"></span>

<script>
    document.getElementById('ai-generate').addEventListener('click', async () => {
        const nameInput = document.querySelector('[name="name"]');
        const category  = document.querySelector('[name="category_id"]');
        const desc      = document.querySelector('[name="description"]');
        const status    = document.getElementById('ai-status');
        const btn       = document.getElementById('ai-generate');

        if (!nameInput.value.trim()) {
            status.textContent = 'Pehle product ka naam likhein.';
            return;
        }

        btn.disabled = true;
        status.textContent = 'Likh raha hai...';

        try {
            const res = await fetch('{{ route('admin.ai.description') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                body: JSON.stringify({
                    name: nameInput.value,
                    category_id: category.value || null,
                }),
            });

            const data = await res.json();

            if (res.ok) {
                desc.value = data.description;
                status.textContent = 'Ho gaya. Review karke edit kar lein.';
            } else {
                status.textContent = data.message || 'Kuch masla aaya, dobara try karein.';
            }
        } catch (e) {
            status.textContent = 'Network ka masla, dobara try karein.';
        } finally {
            btn.disabled = false;
        }
    });
</script>