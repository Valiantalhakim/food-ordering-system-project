@extends('layouts.admin')

@section('title', 'Dashboard Admin - Pesanan')

@section('content')
<section class="space-y-6">
    <header class="flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary">Dashboard Admin</p>
            <h1 class="text-3xl font-bold leading-tight">Data Pesanan</h1>
            <p class="text-slate-300">Ringkasan pesanan yang masuk beserta detail item.</p>
        </div>
    </header>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-white/10 bg-black/60 p-6 shadow-2xl shadow-black/40 backdrop-blur">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-primary">Pesanan & Item</h2>
                    <p class="text-sm text-slate-300">Dari tabel pesanan + detail_pesanan.</p>
                </div>
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-slate-100">{{ $pesanan->count() }} pesanan</span>
            </div>

            <div class="space-y-4 max-h-[70vh] overflow-auto pr-1">
                @forelse($pesanan as $order)
                    <article class="space-y-3 rounded-xl border border-white/10 bg-white/5 p-4 shadow shadow-black/30">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-accent">{{ $order->nomor_pesanan }}</p>
                                <h3 class="text-lg font-semibold text-slate-100">{{ $order->nama_pembeli }}</h3>
                                <p class="text-sm text-slate-300">{{ $order->no_handphone }}</p>
                                <p class="text-xs text-slate-400">Tipe: {{ $order->tipe_pesanan === 'take_away' ? 'Take Away' : 'Dine In' }}</p>
                                <p class="text-xs text-slate-400">No. Meja: {{ $order->no_meja ?: '-' }}</p>
                                <p class="text-sm font-semibold text-primary mt-1">Total: Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
                            </div>
                            <span class="rounded-full border border-accent/50 bg-accent/10 px-3 py-1 text-xs font-semibold text-accent">{{ ucfirst($order->status) }}</span>
                        </div>

                        <div class="rounded-lg border border-white/10 bg-black/40 p-3">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-400">Item</p>
                            <div class="space-y-2">
                                @forelse($order->details as $detail)
                                    <div class="flex items-start justify-between gap-2 rounded-lg border border-white/5 bg-white/5 px-3 py-2 text-sm">
                                        <div>
                                            <p class="font-semibold text-slate-100">{{ $detail->nama_menu }}</p>
                                            <p class="text-xs text-slate-400">Qty: {{ $detail->jumlah }} x Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</p>
                                            @if($detail->catatan)
                                                <p class="text-xs text-slate-400">Catatan: {{ $detail->catatan }}</p>
                                            @endif
                                        </div>
                                        <div class="text-right text-primary font-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</div>
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-400">Belum ada item.</p>
                                @endforelse
                            </div>
                        </div>

                        <p class="text-[11px] text-slate-500">Dibuat: {{ $order->created_at?->format('d M Y H:i') }}</p>
                    </article>
                @empty
                    <p class="text-slate-300">Belum ada pesanan.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-2xl border border-white/10 bg-black/60 p-6 shadow-2xl shadow-black/40 backdrop-blur">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-primary">Data Cust</h2>
                    <p class="text-sm text-slate-300">Data asli yang disubmit cust.</p>
                </div>
                <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-xs font-semibold text-slate-100">{{ $custs->count() }} data</span>
            </div>

            <div class="space-y-3 max-h-[70vh] overflow-auto pr-1">
                @forelse($custs as $cust)
                    <article class="rounded-xl border border-white/10 bg-white/5 p-4 shadow shadow-black/30">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-100">{{ $cust->nama }}</h3>
                                <p class="text-sm text-slate-300">{{ $cust->no_hp }}</p>
                                <p class="text-xs text-slate-400">Tipe: {{ $cust->tipe_pesanan === 'take_away' ? 'Take Away' : 'Dine In' }}</p>
                                <p class="text-xs text-slate-400">No. Meja: {{ $cust->no_meja ?: '-' }}</p>
                            </div>
                            <div class="text-right text-primary font-bold">
                                <p class="text-sm text-slate-300">Subtotal: Rp {{ number_format($cust->subtotal, 0, ',', '.') }}</p>
                                <p class="text-sm text-slate-300">Pajak: Rp {{ number_format($cust->pajak, 0, ',', '.') }}</p>
                                <p class="text-lg">Rp {{ number_format($cust->total, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <p class="mt-2 text-[11px] text-slate-500">Dibuat: {{ $cust->created_at?->format('d M Y H:i') }}</p>
                    </article>
                @empty
                    <p class="text-slate-300">Belum ada data cust.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
