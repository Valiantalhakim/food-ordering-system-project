(() => {
    const root = document.querySelector('[data-page="cart"]');
    if (!root) return;

    const listEl = document.getElementById('cart-list');
    const summaryCount = document.getElementById('summary-count');
    const summaryTotal = document.getElementById('summary-total');
    const nextBtn = document.getElementById('next-button');
    const backBtn = document.getElementById('back-button');

    const cartKey = 'cartItems';
    const nextUrl = root.dataset.nextUrl || '';
    const backUrl = root.dataset.backUrl || '';
    const detailTemplate = root.dataset.detailUrlTemplate || '';

    const formatRupiah = (value) =>
        new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 })
            .format(value)
            .replace('Rp', 'Rp ');

    const load = () => {
        try {
            return JSON.parse(localStorage.getItem(cartKey) || '[]');
        } catch (_) {
            return [];
        }
    };

    const save = (items) => localStorage.setItem(cartKey, JSON.stringify(items));

    const render = () => {
        const items = load();
        if (!listEl || !summaryCount || !summaryTotal) return;

        if (!items.length) {
            listEl.innerHTML =
                '<div class="rounded-2xl border border-white/10 bg-white/5 p-6 text-slate-200 shadow-2xl shadow-black/40">Keranjang kosong. Silakan pilih menu terlebih dahulu.</div>';
            summaryCount.textContent = '0';
            summaryTotal.textContent = 'Rp 0';
            return;
        }

        let totalQty = 0;
        let totalPrice = 0;
        listEl.innerHTML = '';

        items.forEach((item, idx) => {
            totalQty += item.jumlah;
            totalPrice += item.subtotal;

            const detailUrl = detailTemplate.replace(':id', item.menu_id);

            const card = document.createElement('article');
            card.className =
                'grid grid-cols-[1fr_auto] items-start gap-4 rounded-2xl border border-white/10 bg-white/5 p-5 text-slate-200 shadow-xl shadow-black/30';
            card.innerHTML = `
                <div class="space-y-2">
                    <div class="flex items-center gap-2">
                        <p class="text-xs font-semibold uppercase tracking-wide text-accent">${item.kategori || ''}</p>
                    </div>
                    <h3 class="text-lg font-semibold">${item.nama_menu}</h3>
                    <p class="text-sm text-slate-300">${item.catatan ? 'Catatan: ' + item.catatan : 'Tanpa catatan'}</p>
                </div>
                <div class="flex flex-col items-end gap-3 text-right">
                    <div class="flex items-center gap-2">
                        <a href="${detailUrl}" class="inline-flex items-center gap-1 rounded-md border border-primary/40 bg-primary/10 px-3 py-2 text-xs font-semibold text-primary transition hover:border-primary/70 hover:bg-primary/20">
                            Edit
                        </a>
                        <button data-action="delete" class="inline-flex items-center gap-1 rounded-md border border-red-400/40 bg-red-500/10 px-3 py-2 text-xs font-semibold text-red-200 transition hover:border-red-300/70 hover:bg-red-500/20">
                            Hapus
                        </button>
                    </div>
                    <div class="text-sm text-slate-300">Qty: ${item.jumlah} x ${formatRupiah(item.harga_satuan)}</div>
                    <div class="text-lg font-bold text-primary">${formatRupiah(item.subtotal)}</div>
                </div>
            `;

            const deleteBtn = card.querySelector('[data-action="delete"]');
            deleteBtn?.addEventListener('click', () => {
                const itemsNow = load();
                itemsNow.splice(idx, 1);
                save(itemsNow);
                render();
            });

            listEl.appendChild(card);
        });

        summaryCount.textContent = totalQty;
        summaryTotal.textContent = formatRupiah(totalPrice);
    };

    nextBtn?.addEventListener('click', () => {
        const items = load();
        if (!items.length) {
            alert('Keranjang kosong. Silakan pilih menu terlebih dahulu.');
            return;
        }
        if (nextUrl) window.location.href = nextUrl;
    });

    backBtn?.addEventListener('click', (e) => {
        e.preventDefault();
        if (backUrl) window.location.href = backUrl;
    });

    render();
})();
