@extends('layouts.user')

@section('title', 'Menu')

@section('content')
<section class="space-y-6" data-page="menu" data-back-url="{{ route('home') }}">
    <div class="space-y-2">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary">Pilih Menu</p>
        <div class="flex flex-wrap items-center gap-3">
            <h1 class="text-3xl font-bold leading-tight">Temukan hidangan terbaik kami</h1>
            <a id="cart-indicator" href="{{ route('cart') }}" aria-label="Lihat keranjang" class="hidden fixed bottom-6 left-1/2 z-30 flex -translate-x-1/2 items-center gap-2 rounded-full border border-accent/60 bg-gradient-to-r from-primary to-accent px-4 py-3 text-sm font-semibold text-black shadow-xl shadow-accent/40 transition hover:-translate-y-0.5 hover:shadow-accent/50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 3h1.386c.51 0 .955.343 1.09.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75M7.5 14.25h10.941c.51 0 .955-.343 1.09-.835l1.179-4.417a1.125 1.125 0 0 0-1.09-1.415H5.106m0 0L4.11 4.272A1.125 1.125 0 0 0 3.024 3.5H2.25" />
                </svg>
                <span class="text-black">Cart:</span>
                <span class="text-black">item <span id="cart-count">0</span></span>
            </a>
        </div>
        <p class="text-slate-300">Semua menu dapat dipesan untuk dine in maupun take away.</p>
    </div>

    <div class="rounded-2xl border border-accent/25 bg-black/50 p-5 shadow-2xl shadow-black/40 backdrop-blur">
        <div class="flex flex-col gap-4">
            <div>
                <h2 class="text-lg font-semibold text-primary">Kategori</h2>
                <p class="text-sm text-slate-300">Filter sesuai kategori favoritmu.</p>
            </div>
            <div class="flex gap-3 overflow-x-auto pb-1 -mx-2 px-2 md:flex-wrap md:overflow-visible md:px-0 md:mx-0">
                <button class="chip inline-flex shrink-0 items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold text-slate-100 transition focus:outline-none" data-filter="all">
                    Semua
                </button>
                @foreach($kategori as $kat)
                    <button class="chip inline-flex shrink-0 items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold text-slate-100 transition focus:outline-none" data-filter="{{ $kat->id }}">
                        {{ $kat->nama_kategori }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($menu as $item)
                <article class="menu-card flex h-full flex-col overflow-hidden rounded-xl border border-white/10 bg-card/80 shadow-lg shadow-black/30 transition hover:-translate-y-1 hover:shadow-accent/30" data-category="{{ $item->kategori_id }}">
                    <div class="menu-thumb grid h-40 place-items-center bg-base/60">
                        <img
                            class="max-h-full max-w-full object-contain"
                            src="{{ asset($item->gambar ?: 'images/menu/empal-gentong.jpg') }}"
                            alt="{{ $item->nama }}"
                            onerror="this.onerror=null;this.src='{{ asset('images/menu/empal-gentong.jpg') }}';"
                        >
                    </div>
                    <div class="flex flex-1 flex-col gap-3 p-4 rounded-xl">
                        <p class="text-xs font-semibold uppercase tracking-wide text-accent">{{ $item->kategori->nama_kategori ?? '-' }}</p>
                        <h3 class="text-lg font-semibold text-black text-glow-green">{{ $item->nama }}</h3>
                        <p class="menu-desc text-sm text-black text-glow-green-soft">{{ $item->deskripsi }}</p>
                        <div class="mt-auto flex items-center justify-between">
                            <span class="price text-lg font-bold text-emerald-400 text-glow-price">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                            <a href="{{ route('menu.detail', $item->id) }}"
                               class="rounded-xl bg-gradient-to-r from-primary to-accent px-4 py-2 text-sm font-semibold text-black shadow-lg shadow-primary/30 transition hover:-translate-y-0.5">
                                Pesan
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-center text-slate-300">Menu belum tersedia. Silakan tambahkan data terlebih dahulu.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/menu-page.js') }}"></script>
@endpush
