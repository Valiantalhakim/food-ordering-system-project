@extends('layouts.user')

@section('title', 'Keranjang')

@section('content')
<section class="space-y-6"
         data-page="cart"
         data-next-url="{{ route('pesanan') }}"
         data-back-url="{{ route('menu') }}"
         data-detail-url-template="{{ route('menu.detail', ':id') }}">
    <header class="flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary">Keranjang</p>
            <h1 class="text-3xl font-bold leading-tight">Ringkasan Pesanan</h1>
            <p class="text-slate-300">Periksa pesananmu sebelum lanjut.</p>
        </div>
    </header>

    <div class="grid gap-6 lg:grid-cols-[2fr_1fr]">
        <div id="cart-list" class="space-y-4">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-6 text-slate-200 shadow-2xl shadow-black/40">
                Memuat keranjang...
            </div>
        </div>

        <aside class="space-y-4 rounded-2xl border border-white/10 bg-black/60 p-5 shadow-2xl shadow-black/40 backdrop-blur">
            <div>
                <h2 class="text-lg font-semibold text-primary">Total</h2>
                <p class="text-sm text-slate-300">Jumlah dan ringkasan harga.</p>
            </div>
            <div class="flex items-center justify-between text-sm text-slate-300">
                <span>Total Item</span>
                <span id="summary-count">0</span>
            </div>
            <div class="border-t border-white/10 pt-3">
                <div class="flex items-center justify-between text-lg font-bold text-primary">
                    <span>Total Harga</span>
                    <span id="summary-total">Rp 0</span>
                </div>
            </div>
            <button type="button" id="next-button" class="w-full rounded-xl bg-gradient-to-r from-primary to-accent px-4 py-3 text-center text-sm font-semibold text-black shadow-lg shadow-primary/30 transition hover:-translate-y-0.5">
                Lanjutkan
            </button>
        </aside>
    </div>
</section>

@push('scripts')
    <script src="{{ asset('js/cart-page.js') }}"></script>
@endpush
@endsection
