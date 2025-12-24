@extends('layouts.user')

@section('title', 'Detail Pesanan')

@section('content')
<section class="space-y-6">
    <header class="flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary">Detail Pesanan</p>
            <h1 class="text-3xl font-bold leading-tight">Ringkasan Akhir</h1>
            <p class="text-slate-300">Periksa kembali data diri dan item sebelum konfirmasi.</p>
        </div>
    </header>

    <div class="grid gap-6 lg:grid-cols-[1.2fr_1fr]">
        <div class="space-y-4 rounded-2xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-black/40 backdrop-blur">
            <div class="space-y-2">
                <p class="text-sm font-semibold text-primary">Data Pemesan</p>
                <div class="grid gap-3 md:grid-cols-2">
                    <div class="rounded-xl border border-white/10 bg-black/40 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Nama</p>
                        <p id="info-nama" class="text-lg font-semibold text-slate-100">-</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/40 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-400">No. Handphone</p>
                        <p id="info-hp" class="text-lg font-semibold text-slate-100">-</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/40 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Tipe Pesanan</p>
                        <p id="info-tipe" class="text-lg font-semibold text-slate-100">-</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/40 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-400">No. Meja</p>
                        <p id="info-meja" class="text-lg font-semibold text-slate-100">-</p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-black/40 p-4">
                        <p class="text-xs uppercase tracking-wide text-slate-400">Pembayaran</p>
                        <p id="info-bayar" class="text-lg font-semibold text-slate-100">-</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between rounded-xl border border-accent/30 bg-black/50 p-4">
                <div class="space-y-1">
                    <p class="text-sm font-semibold text-primary">Total Pesanan</p>
                    <p class="text-slate-300 text-sm">Subtotal + Pajak 10%</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-slate-300">Subtotal: <span id="subtotal" class="font-semibold text-slate-100">Rp 0</span></p>
                    <p class="text-sm text-slate-300">Pajak (10%): <span id="tax" class="font-semibold text-slate-100">Rp 0</span></p>
                    <p class="text-xl font-bold text-primary" id="grand-total">Rp 0</p>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('pesanan') }}" class="rounded-xl border border-white/20 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-100 transition hover:-translate-y-0.5 hover:border-accent/60 hover:shadow-lg hover:shadow-accent/30">
                    Ubah Data
                </a>
                @if(isset($cust))
                    <a href="{{ route('pembayaran', ['id' => $cust->id]) }}" class="rounded-xl bg-gradient-to-r from-primary to-accent px-6 py-3 text-sm font-semibold text-black shadow-lg shadow-primary/30 transition hover:-translate-y-0.5">
                        Lanjut ke Pembayaran
                    </a>
                @endif
            </div>
        </div>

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

        const formatRupiah = (value) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value).replace('Rp', 'Rp ');

        const loadItems = () => {
            try { return JSON.parse(localStorage.getItem(cartKey) || '[]'); }
            catch (_) { return []; }
        };

        const renderItems = () => {
            const items = loadItems();
            if (!items.length) {
                itemsEl.innerHTML = '<div class="rounded-xl border border-white/10 bg-white/5 p-4 text-slate-200">Keranjang kosong. Silakan pilih menu terlebih dahulu.</div>';
                return;
            }
            itemsEl.innerHTML = '';
            items.forEach(item => {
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
        };

        @if(isset($cust))
            document.getElementById('info-nama').textContent = "{{ $cust->nama }}";
            document.getElementById('info-hp').textContent = "{{ $cust->no_hp }}";
            document.getElementById('info-tipe').textContent = "{{ $cust->tipe_pesanan === 'take_away' ? 'Take Away' : 'Dine In' }}";
            document.getElementById('info-meja').textContent = "{{ $cust->tipe_pesanan === 'take_away' ? '-' : ($cust->no_meja ?? '-') }}";
            document.getElementById('info-bayar').textContent = "{{ $cust->jenis_pembayaran === 'cash' ? 'Cash' : 'QRIS' }}";
            document.getElementById('subtotal').textContent = "{{ 'Rp ' . number_format($cust->subtotal, 0, ',', '.') }}";
            document.getElementById('tax').textContent = "{{ 'Rp ' . number_format($cust->pajak, 0, ',', '.') }}";
            document.getElementById('grand-total').textContent = "{{ 'Rp ' . number_format($cust->total, 0, ',', '.') }}";
        @endif

        renderItems();
    })();
</script>
@endpush
@endsection
