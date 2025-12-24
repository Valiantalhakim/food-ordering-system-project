@extends('layouts.user')

@section('title', 'Pesanan')

@section('content')
<section class="space-y-6">
    <header class="flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary">Data Pemesan</p>
            <h1 class="text-3xl font-bold leading-tight">Lengkapi Pesanan</h1>
            <p class="text-slate-300">Isi data diri dan metode pembayaran, lalu konfirmasi pesanan.</p>
        </div>
    </header>

    <div class="grid gap-6 lg:grid-cols-[2fr_1fr]">
        <form id="form-pesanan" action="{{ route('pesanan.store') }}" method="POST" class="space-y-4 rounded-2xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-black/40 backdrop-blur">
            @csrf
            <input type="hidden" name="tipe_pesanan" id="input-tipe" value="dine_in">
            <input type="hidden" name="jenis_pembayaran" id="input-bayar" value="qris">
            <input type="hidden" name="subtotal" id="input-subtotal" value="0">
            <input type="hidden" name="pajak" id="input-pajak" value="0">
            <input type="hidden" name="total" id="input-total" value="0">
            <input type="hidden" name="items" id="input-items" value="[]">

            <div class="grid gap-4 md:grid-cols-2">
                <label class="flex flex-col gap-2">
                    <span class="text-sm font-semibold text-slate-100">Nama</span>
                    <input name="nama" id="nama" type="text" class="rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 placeholder:text-slate-500 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40" placeholder="Nama lengkap" required>
                </label>
                <label class="flex flex-col gap-2">
                    <span class="text-sm font-semibold text-slate-100">No. Handphone</span>
                    <input name="no_hp" id="no_hp" type="tel" class="rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 placeholder:text-slate-500 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40" placeholder="08xxxxxxxxxx" required>
                </label>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div class="flex flex-col gap-2">
                    <span class="text-sm font-semibold text-slate-100">Tipe Pesanan</span>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" data-tipe="dine_in" class="tipe-btn rounded-xl border border-white/10 bg-white/10 px-4 py-3 text-sm font-semibold text-slate-100 transition hover:border-accent/60">Dine In</button>
                        <button type="button" data-tipe="take_away" class="tipe-btn rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-slate-100 transition hover:border-accent/60">Take Away</button>
                    </div>
                </div>
                <label class="flex flex-col gap-2">
                    <span class="text-sm font-semibold text-slate-100">No. Meja (opsional)</span>
                    <input name="no_meja" id="no_meja" type="text" class="rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 placeholder:text-slate-500 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40" placeholder="Isi jika dine in">
                </label>
            </div>

            <div class="flex flex-col gap-2">
                <span class="text-sm font-semibold text-slate-100">Jenis Pembayaran</span>
                <div class="grid grid-cols-2 gap-3 md:grid-cols-3">
                    <button type="button" data-bayar="qris" class="pay-btn rounded-xl border border-white/10 bg-white/10 px-4 py-3 text-sm font-semibold text-slate-100 transition hover:border-accent/60">QRIS</button>
                    <button type="button" data-bayar="cash" class="pay-btn rounded-xl border border-white/10 bg-white/5 px-4 py-3 text-sm font-semibold text-slate-100 transition hover:border-accent/60">Cash</button>
                </div>
            </div>

            <div class="flex items-center justify-between rounded-xl border border-accent/30 bg-black/50 p-4">
                <div class="space-y-1">
                    <p class="text-sm font-semibold text-primary">Total Pesanan</p>
                    <p class="text-slate-300 text-sm">Termasuk pajak 10%</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-slate-300">Subtotal: <span id="subtotal" class="font-semibold text-slate-100">Rp 0</span></p>
                    <p class="text-sm text-slate-300">Pajak (10%): <span id="tax" class="font-semibold text-slate-100">Rp 0</span></p>
                    <p class="text-xl font-bold text-primary" id="grand-total">Rp 0</p>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="rounded-xl bg-gradient-to-r from-primary to-accent px-6 py-3 text-sm font-semibold text-black shadow-lg shadow-primary/30 transition hover:-translate-y-0.5">
                    Buat Pesanan
                </button>
            </div>
        </form>

        <aside class="space-y-4 rounded-2xl border border-white/10 bg-black/60 p-5 shadow-2xl shadow-black/40 backdrop-blur">
            <div>
                <h2 class="text-lg font-semibold text-primary">Ringkasan Item</h2>
                <p class="text-sm text-slate-300">Item yang akan dipesan.</p>
            </div>
            <div id="order-items" class="space-y-3">
                <div class="rounded-xl border border-white/10 bg-white/5 p-4 text-slate-200">Memuat item...</div>
            </div>
        </aside>
    </div>
</section>

@push('scripts')
<script>
    (() => {
        const cartKey = 'cartItems';
        const itemsEl = document.getElementById('order-items');
        const subtotalEl = document.getElementById('subtotal');
        const taxEl = document.getElementById('tax');
        const grandEl = document.getElementById('grand-total');
        const tipeButtons = document.querySelectorAll('.tipe-btn');
        const bayarButtons = document.querySelectorAll('.pay-btn');
        const noMeja = document.getElementById('no_meja');
        const backBtn = document.getElementById('back-button');
        const form = document.getElementById('form-pesanan');
        const inputTipe = document.getElementById('input-tipe');
        const inputBayar = document.getElementById('input-bayar');
        const inputSubtotal = document.getElementById('input-subtotal');
        const inputPajak = document.getElementById('input-pajak');
        const inputTotal = document.getElementById('input-total');
        const inputItems = document.getElementById('input-items');

        let tipePesanan = 'dine_in';
        let jenisBayar = 'qris';
        let subtotal = 0;

        const formatRupiah = (value) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value).replace('Rp', 'Rp ');

        const setActive = (buttons, value, key) => {
            buttons.forEach(btn => {
                const isActive = btn.dataset[key] === value;
                btn.classList.toggle('border-accent/60', isActive);
                btn.classList.toggle('bg-white/10', isActive);
                btn.classList.toggle('bg-white/5', !isActive);
                btn.classList.toggle('shadow-lg', isActive);
                btn.classList.toggle('shadow-accent/30', isActive);
            });
        };

        const loadItems = () => {
            try { return JSON.parse(localStorage.getItem(cartKey) || '[]'); }
            catch (_) { return []; }
        };

        const renderItems = () => {
            const items = loadItems();
            if (!items.length) {
                itemsEl.innerHTML = '<div class="rounded-xl border border-white/10 bg-white/5 p-4 text-slate-200">Keranjang kosong. Silakan pilih menu terlebih dahulu.</div>';
                subtotal = 0;
                renderTotals();
                return;
            }

            itemsEl.innerHTML = '';
            subtotal = 0;

            items.forEach(item => {
                subtotal += item.subtotal || 0;
                const card = document.createElement('article');
                card.className = 'grid grid-cols-[1fr_auto] gap-3 rounded-xl border border-white/10 bg-white/5 p-4 text-slate-200 shadow shadow-black/30';
                card.innerHTML = `
                    <div class="space-y-1">
                        <p class="text-xs font-semibold uppercase tracking-wide text-accent">${item.kategori || ''}</p>
                        <h3 class="text-base font-semibold">${item.nama_menu}</h3>
                        <p class="text-sm text-slate-300">${item.catatan ? 'Catatan: ' + item.catatan : 'Tanpa catatan'}</p>
                        <p class="text-sm text-slate-400">Qty: ${item.jumlah} x ${formatRupiah(item.harga_satuan)}</p>
                    </div>
                    <div class="text-right text-primary font-bold">${formatRupiah(item.subtotal || 0)}</div>
                `;
                itemsEl.appendChild(card);
            });

            renderTotals();
        };

        const renderTotals = () => {
            const tax = subtotal * 0.10;
            const grand = subtotal + tax;
            subtotalEl.textContent = formatRupiah(subtotal);
            taxEl.textContent = formatRupiah(tax);
            grandEl.textContent = formatRupiah(grand);
        };

        tipeButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                tipePesanan = btn.dataset.tipe;
                setActive(tipeButtons, tipePesanan, 'tipe');
                if (tipePesanan === 'take_away') {
                    noMeja.value = '';
                    noMeja.disabled = true;
                    noMeja.classList.add('opacity-50');
                } else {
                    noMeja.disabled = false;
                    noMeja.classList.remove('opacity-50');
                }
            });
        });

        bayarButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                jenisBayar = btn.dataset.bayar;
                setActive(bayarButtons, jenisBayar, 'bayar');
            });
        });

        if (form) {
            form.addEventListener('submit', (e) => {
                const items = loadItems();
                if (!items.length) {
                    e.preventDefault();
                    alert('Keranjang kosong. Silakan pilih menu terlebih dahulu.');
                    return;
                }
                inputSubtotal.value = subtotal.toFixed(2);
                const tax = subtotal * 0.10;
                inputPajak.value = tax.toFixed(2);
                inputTotal.value = (subtotal + tax).toFixed(2);
                inputTipe.value = tipePesanan;
                inputBayar.value = jenisBayar;
                inputItems.value = JSON.stringify(items);
            });
        }

        setActive(tipeButtons, tipePesanan, 'tipe');
        setActive(bayarButtons, jenisBayar, 'bayar');
        renderItems();

        if (backBtn) {
            backBtn.addEventListener('click', (e) => {
                e.preventDefault();
                window.location.href = "{{ route('cart') }}";
            });
        }
    })();
</script>
@endpush
@endsection
