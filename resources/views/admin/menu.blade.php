@extends('layouts.admin')

@section('title', 'Dashboard Kelola Menu')

@section('content')
<section class="space-y-6">
    <header class="flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary">Dashboard Kelola Menu</p>
            <h1 class="text-3xl font-bold leading-tight">Kelola Menu</h1>
            <p class="text-slate-300">Tambah, ubah, atau hapus menu.</p>
        </div>
    </header>

    <div class="grid gap-6 lg:grid-cols-[1.1fr_1fr]">
        <div class="rounded-2xl border border-white/10 bg-black/50 p-6 shadow-2xl shadow-black/40">
            <h2 class="text-lg font-semibold text-primary mb-4">Form Menu</h2>
            <form action="{{ $edit ? route('admin.menu.update', $edit->id) : route('admin.menu.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @if($edit)
                    @method('PUT')
                @endif
                <div class="grid gap-4 md:grid-cols-2">
                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-semibold text-slate-100">Nama Menu</span>
                        <input name="nama_menu" value="{{ old('nama_menu', $edit->nama_menu ?? '') }}" required class="rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40">
                    </label>
                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-semibold text-slate-100">Harga</span>
                        <input name="harga" type="number" step="0.01" value="{{ old('harga', $edit->harga ?? '') }}" required class="rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40">
                    </label>
                </div>

        <label class="flex flex-col gap-2">
            <span class="text-sm font-semibold text-slate-100">Kategori</span>
            <select name="kategori_id" required class="rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40">
                <option value="">Pilih kategori</option>
                @foreach($kategori as $kat)
                    <option value="{{ $kat->id }}" @selected(old('kategori_id', $edit->kategori_id ?? '') == $kat->id)>{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </label>

                <label class="flex flex-col gap-2">
                    <span class="text-sm font-semibold text-slate-100">Deskripsi</span>
                    <textarea name="deskripsi" rows="3" class="rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40" placeholder="Deskripsi menu">{{ old('deskripsi', $edit->deskripsi ?? '') }}</textarea>
                </label>

                <div class="grid gap-4 md:grid-cols-2">
                    <label class="flex flex-col gap-2">
                        <span class="text-sm font-semibold text-slate-100">Foto Menu (upload)</span>
                        <input name="foto_menu" type="file" accept="image/*" class="rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40">
                        @if(!empty($edit?->foto_menu))
                            <span class="text-xs text-slate-400">Saat ini: {{ $edit->foto_menu }}</span>
                        @endif
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $edit->is_active ?? true)) class="h-5 w-5 rounded border-white/30 bg-black/50 text-primary focus:ring-accent/60">
                        <span class="text-sm text-slate-100">Aktif</span>
                    </label>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="rounded-xl bg-gradient-to-r from-primary to-accent px-5 py-3 text-sm font-semibold text-black shadow-lg shadow-primary/30 transition hover:-translate-y-0.5">
                        {{ $edit ? 'Update Menu' : 'Tambah Menu' }}
                    </button>
                    @if($edit)
                        <a href="{{ route('admin.menu') }}" class="rounded-xl border border-white/20 bg-white/5 px-5 py-3 text-sm font-semibold text-slate-100 transition hover:-translate-y-0.5 hover:border-accent/60 hover:shadow-lg hover:shadow-accent/30">Batal</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="rounded-2xl border border-white/10 bg-black/60 p-6 shadow-2xl shadow-black/40 backdrop-blur">
            <h2 class="text-lg font-semibold text-primary mb-4">Daftar Menu</h2>
            <div class="space-y-3">
                @forelse($menus as $menu)
                    <div class="flex items-start justify-between gap-3 rounded-xl border border-white/10 bg-white/5 p-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-accent">{{ $menu->kategori->nama ?? '-' }}</p>
                            <h3 class="text-lg font-semibold">{{ $menu->nama }}</h3>
                            <p class="text-sm text-slate-300">{{ $menu->deskripsi }}</p>
                            <p class="text-sm font-semibold text-primary">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                            <p class="text-xs text-slate-400">{{ $menu->is_active ? 'Aktif' : 'Nonaktif' }}</p>
                        </div>
                        <div class="flex flex-col items-end gap-2">
                            <a href="{{ route('admin.menu', ['edit' => $menu->id]) }}" class="rounded-lg border border-white/20 px-3 py-2 text-xs font-semibold text-slate-100 hover:border-accent/60">Edit</a>
                            <form action="{{ route('admin.menu.destroy', $menu->id) }}" method="POST" onsubmit="return confirm('Hapus menu ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-lg border border-red-400/70 px-3 py-2 text-xs font-semibold text-red-200 hover:bg-red-500/10">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-slate-300">Belum ada menu.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-white/10 bg-black/60 p-6 shadow-2xl shadow-black/40 backdrop-blur">
        <h2 class="text-lg font-semibold text-primary mb-4">Tambah Kategori</h2>
        <form action="{{ route('admin.kategori.store') }}" method="POST" class="flex flex-wrap items-center gap-3">
            @csrf
            <input name="nama_kategori" required class="flex-1 min-w-[200px] rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40" placeholder="Nama kategori">
            <button class="rounded-xl bg-gradient-to-r from-primary to-accent px-5 py-3 text-sm font-semibold text-black shadow-lg shadow-primary/30 transition hover:-translate-y-0.5">Tambah</button>
        </form>
    </div>
</section>
@endsection
