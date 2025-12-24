@extends('layouts.admin')

@section('title', 'Home Dashboard Admin')

@section('content')
<section class="space-y-6">
    <header class="space-y-2">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary">Dashboard</p>
        <h1 class="text-3xl font-bold leading-tight">Selamat Datang, Admin</h1>
        <p class="text-slate-300">Selamat Bekerja Dengan Semangat</p>
    </header>

    <div class="grid gap-4 sm:grid-cols-2">
        <a href="{{ route('admin.menu') }}" class="group rounded-2xl border border-white/10 bg-gradient-to-br from-primary/15 via-white/5 to-accent/15 p-6 shadow-2xl shadow-black/40 transition hover:-translate-y-1 hover:shadow-accent/30">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-primary">Kelola Menu</p>
                    <h2 class="text-xl font-bold text-slate-100">CRUD Menu & Kategori</h2>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl border border-primary/50 bg-primary/15 text-primary text-lg font-bold">?</div>
            </div>
            <p class="mt-3 text-sm text-slate-300">Tambah, edit, hapus menu dan kategori restoran.</p>
        </a>

        <a href="{{ route('admin.pesanan') }}" class="group rounded-2xl border border-white/10 bg-gradient-to-br from-accent/15 via-white/5 to-primary/15 p-6 shadow-2xl shadow-black/40 transition hover:-translate-y-1 hover:shadow-accent/30">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-accent">Pesanan</p>
                    <h2 class="text-xl font-bold text-slate-100">Data Pesanan & Cust</h2>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl border border-accent/50 bg-accent/15 text-accent text-lg font-bold">?</div>
            </div>
            <p class="mt-3 text-sm text-slate-300">Lihat pesanan masuk dan data cust yang dikirim.</p>
        </a>

        @if(auth()->user()?->role === 'owner')
        <a href="{{ route('admin.staff') }}" class="group rounded-2xl border border-white/10 bg-gradient-to-br from-primary/10 via-white/5 to-accent/10 p-6 shadow-2xl shadow-black/40 transition hover:-translate-y-1 hover:shadow-accent/30">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-primary">Kelola Staf</p>
                    <h2 class="text-xl font-bold text-slate-100">Tambah / Edit / Hapus Staf</h2>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl border border-primary/50 bg-primary/10 text-primary text-lg font-bold">↗</div>
            </div>
            <p class="mt-3 text-sm text-slate-300">Hanya owner yang dapat mengelola akun staf dan owner.</p>
        </a>
        @endif
    </div>
</section>
@endsection
