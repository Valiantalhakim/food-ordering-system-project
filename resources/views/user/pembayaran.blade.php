@extends('layouts.user')

@section('title', 'Pembayaran')

@section('content')
<section class="space-y-6">
    <header class="flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary">Pembayaran</p>
            <h1 class="text-3xl font-bold leading-tight">Selesaikan Pembayaran</h1>
            <p class="text-slate-300">Gunakan QRIS jika dipilih, atau bayar tunai ke kasir.</p>
        </div>
    </header>

    <div class="grid gap-6 lg:grid-cols-[1.2fr_1fr]">
        <div class="space-y-4 rounded-2xl border border-white/10 bg-white/5 p-6 shadow-2xl shadow-black/40 backdrop-blur">
            <div id="payment-qris" class="hidden space-y-4">
                <p class="text-sm font-semibold text-primary">Pembayaran via QRIS</p>
                <div class="flex flex-col items-center gap-3 rounded-2xl border border-accent/30 bg-black/60 p-6 shadow-lg shadow-black/40">
                    <img src="{{ asset('images/qris-dummy.svg') }}" alt="QRIS Dummy" class="h-64 w-64 object-contain">
                    <p class="text-slate-200 text-sm">Scan kode ini dengan aplikasi pembayaranmu.</p>
                </div>
            </div>
            <div id="payment-cash" class="hidden space-y-3">
                <p class="text-sm font-semibold text-primary">Pembayaran Tunai</p>
                <div class="rounded-2xl border border-accent/30 bg-black/60 p-5 shadow-lg shadow-black/40">
                    <p class="text-slate-200">Silakan bayar langsung ke kasir. Tunjukkan kode pesanan Anda.</p>
                </div>
            </div>
        </div>

        <aside class="space-y-4 rounded-2xl border border-white/10 bg-black/60 p-5 shadow-2xl shadow-black/40 backdrop-blur">
            <div>
                <h2 class="text-lg font-semibold text-primary">Ringkasan</h2>
                <p class="text-sm text-slate-300">Rangkuman total pembayaran.</p>
            </div>
            <div class="flex items-center justify-between text-sm text-slate-300">
                <span>Subtotal</span>
                <span id="subtotal">Rp 0</span>
            </div>
            <div class="flex items-center justify-between text-sm text-slate-300">
                <span>Pajak (10%)</span>
                <span id="tax">Rp 0</span>
            </div>
            <div class="border-t border-white/10 pt-3">
                <div class="flex items-center justify-between text-lg font-bold text-primary">
                    <span>Total</span>
                    <span id="grand-total">Rp 0</span>
                </div>
            </div>
            <button type="button" id="finish-payment" class="w-full rounded-xl bg-gradient-to-r from-primary to-accent px-4 py-3 text-center text-sm font-semibold text-black shadow-lg shadow-primary/30 transition hover:-translate-y-0.5">
                Pesanan Selesai
            </button>
        </aside>
    </div>
</section>

@push('scripts')
<script>
    (() => {
        const cartKey = 'cartItems';
        const subtotalEl = document.getElementById('subtotal');
        const taxEl = document.getElementById('tax');
        const grandEl = document.getElementById('grand-total');
        const qrisBox = document.getElementById('payment-qris');
        const cashBox = document.getElementById('payment-cash');
        const finishBtn = document.getElementById('finish-payment');
        const backBtn = document.getElementById('back-button');

        const isQris = "{{ isset($cust) && $cust->jenis_pembayaran === 'qris' ? 'true' : 'false' }}" === 'true';
        const subtotal = {{ isset($cust) ? (float) $cust->subtotal : 0 }};
        const tax = {{ isset($cust) ? (float) $cust->pajak : 0 }};
        const total = {{ isset($cust) ? (float) $cust->total : 0 }};

        const formatRupiah = (value) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value).replace('Rp', 'Rp ');

        subtotalEl.textContent = formatRupiah(subtotal);
        taxEl.textContent = formatRupiah(tax);
        grandEl.textContent = formatRupiah(total);

        if (isQris) {
            qrisBox.classList.remove('hidden');
            cashBox.classList.add('hidden');
        } else {
            cashBox.classList.remove('hidden');
            qrisBox.classList.add('hidden');
        }

        if (finishBtn) {
            finishBtn.addEventListener('click', () => {
                alert('Terima kasih! Pesanan Anda dicatat.');
                localStorage.removeItem(cartKey);
                window.location.href = "{{ route('home') }}";
            });
        }

        if (backBtn) {
            backBtn.addEventListener('click', (e) => {
                e.preventDefault();
                @if(isset($cust))
                    window.location.href = "{{ route('pesanan.detail', ['id' => $cust->id]) }}";
                @else
                    window.location.href = "{{ route('pesanan') }}";
                @endif
            });
        }
    })();
</script>
@endpush
@endsection
