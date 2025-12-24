@extends('layouts.user')

@section('title', 'Detail Pesanan')

@section('content')
@php
    $harga = (float) $item->harga;
@endphp
<section class="space-y-6"
         data-page="additional"
         data-base-price="{{ $harga }}"
         data-menu-id="{{ $item->id }}"
         data-menu-name="{{ $item->nama_menu ?? $item->nama ?? '' }}"
         data-kategori="{{ $item->kategori->nama_kategori ?? '' }}"
         data-foto="{{ $item->gambar ?? $item->foto_menu ?? '' }}"
         data-back-url="{{ route('menu') }}">
    <header class="flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary">Detail Menu</p>
            <h1 class="text-3xl font-bold leading-tight">{{ $item->nama }}</h1>
            <p class="text-sm text-slate-300">{{ $item->kategori->nama_kategori ?? 'Kategori' }}</p>
        </div>
        <div class="rounded-xl bg-gradient-to-r from-primary to-accent px-4 py-2 text-lg font-semibold text-black shadow-lg shadow-primary/30">
            Rp {{ number_format($harga, 0, ',', '.') }}
        </div>
    </header>

    <div class="grid gap-6 lg:grid-cols-[2fr_1fr]">
        <div class="space-y-4 rounded-2xl border border-white/10 bg-black/50 p-5 shadow-2xl shadow-black/40 backdrop-blur">
            <div class="grid gap-4 md:grid-cols-[1.2fr_1fr] md:items-center">
                <div class="overflow-hidden rounded-xl border border-white/10 bg-base/60">
                    <img class="h-full w-full max-h-80 object-contain"
                         src="{{ asset($item->gambar ?: 'images/menu/empal-gentong.jpg') }}"
                         alt="{{ $item->nama }}"
                         onerror="this.onerror=null;this.src='{{ asset('images/menu/empal-gentong.jpg') }}';">
                </div>
                <div class="space-y-3">
                    <p class="text-slate-200">{{ $item->deskripsi ?? 'Belum ada deskripsi.' }}</p>
                    <div class="inline-flex items-center gap-2 rounded-full border border-accent/40 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-primary">
                        {{ $item->kategori->nama_kategori ?? 'Kategori' }}
                    </div>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <label class="flex flex-col gap-2 rounded-xl border border-white/10 bg-white/5 p-4">
                    <span class="text-sm font-semibold text-slate-100">Catatan untuk dapur</span>
                    <textarea id="catatan" rows="3" class="rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 placeholder:text-slate-500 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40" placeholder="Contoh: makanan tidak pedas, esnya sedikit"></textarea>
                </label>

                <div class="flex flex-col gap-3 rounded-xl border border-white/10 bg-white/5 p-4">
                    <span class="text-sm font-semibold text-slate-100">Kuantitas</span>
                    <div class="flex items-center justify-between rounded-lg border border-white/10 bg-black/40 p-3">
                        <button type="button" id="qty-minus" class="h-10 w-10 rounded-lg border border-white/10 bg-white/5 text-xl font-bold text-slate-100 transition hover:border-accent/60 hover:text-primary">-</button>
                        <div class="flex flex-col items-center">
                            <span id="qty-display" class="text-2xl font-bold">1</span>
                            <span class="text-xs uppercase tracking-wide text-slate-400">porsi</span>
                        </div>
                        <button type="button" id="qty-plus" class="h-10 w-10 rounded-lg border border-white/10 bg-white/5 text-xl font-bold text-slate-100 transition hover:border-accent/60 hover:text-primary">+</button>
                    </div>
                </div>
            </div>
        </div>

        <aside class="space-y-4 rounded-2xl border border-white/10 bg-black/60 p-5 shadow-2xl shadow-black/40 backdrop-blur">
            <div>
                <h2 class="text-lg font-semibold text-primary">Ringkasan</h2>
                <p class="text-sm text-slate-300">Periksa sebelum lanjut.</p>
            </div>

            <div class="flex items-center justify-between text-sm text-slate-300">
                <span>Harga per porsi</span>
                <span>Rp {{ number_format($harga, 0, ',', '.') }}</span>
            </div>
            <div class="flex items-center justify-between text-sm text-slate-300">
                <span>Kuantitas</span>
                <span id="summary-qty">1</span>
            </div>
            <div class="border-t border-white/10 pt-3">
                <div class="flex items-center justify-between text-lg font-bold text-primary">
                    <span>Total</span>
                    <span id="summary-total">Rp {{ number_format($harga, 0, ',', '.') }}</span>
                </div>
            </div>

            <button type="button" id="add-to-cart" class="w-full rounded-xl bg-gradient-to-r from-primary to-accent px-4 py-3 text-center text-sm font-semibold text-black shadow-lg shadow-primary/30 transition hover:-translate-y-0.5">
                Tambah ke Pesanan
            </button>
        </aside>
    </div>
</section>

@push('scripts')
    <script src="{{ asset('js/additional-page.js') }}"></script>
@endpush
@endsection
