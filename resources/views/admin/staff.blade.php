@extends('layouts.admin')

@section('title', 'Kelola Staf')

@section('content')
<section class="space-y-6">
    <header class="space-y-2">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary">Owner</p>
        <h1 class="text-3xl font-bold leading-tight">Kelola Staf</h1>
        <p class="text-slate-300">Tambah, ubah, hapus akun staf dan update profil owner.</p>
    </header>

    @if(session('success'))
        <div class="rounded-lg border border-accent/40 bg-accent/10 px-4 py-2 text-sm text-accent">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="rounded-lg border border-red-400/40 bg-red-500/10 px-4 py-2 text-sm text-red-200">
            <ul class="list-disc space-y-1 pl-5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-white/10 bg-black/60 p-6 shadow-2xl shadow-black/40 backdrop-blur">
            <h2 class="text-lg font-semibold text-primary mb-4">Tambah Staf</h2>
            <form action="{{ route('admin.staff.store') }}" method="POST" class="space-y-3">
                @csrf
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-100">Username</label>
                    <input name="username" value="{{ old('username') }}" required class="w-full rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-100">Nama Lengkap</label>
                    <input name="nama_lengkap" value="{{ old('nama_lengkap') }}" required class="w-full rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-semibold text-slate-100">Password</label>
                    <input type="password" name="password" required class="w-full rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40">
                </div>
                <button class="w-full rounded-xl bg-gradient-to-r from-primary to-accent px-4 py-3 text-sm font-semibold text-black shadow-lg shadow-primary/30 transition hover:-translate-y-0.5">Simpan Staf</button>
            </form>
        </div>

        <div class="rounded-2xl border border-white/10 bg-black/60 p-6 shadow-2xl shadow-black/40 backdrop-blur">
            <h2 class="text-lg font-semibold text-primary mb-4">Data Staf</h2>
            <div class="space-y-3 max-h-[60vh] overflow-auto pr-1">
                @forelse($staff as $user)
                    <article class="space-y-3 rounded-xl border border-white/10 bg-white/5 p-4 shadow shadow-black/30">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-accent">Staf</p>
                                <h3 class="text-lg font-semibold text-slate-100">{{ $user->nama_lengkap }}</h3>
                                <p class="text-sm text-slate-300">{{ $user->username }}</p>
                                <p class="text-xs text-slate-400">Status: {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</p>
                            </div>
                        </div>
                        <form action="{{ route('admin.staff.update', $user->id) }}" method="POST" class="space-y-2">
                            @csrf
                            @method('PUT')
                            <div class="grid gap-2 md:grid-cols-2">
                                <input name="username" value="{{ $user->username }}" required class="rounded-lg border border-white/10 bg-black/50 p-2 text-sm text-slate-100">
                                <input name="nama_lengkap" value="{{ $user->nama_lengkap }}" required class="rounded-lg border border-white/10 bg-black/50 p-2 text-sm text-slate-100">
                            </div>
                            <input type="password" name="password" placeholder="Password baru (opsional)" class="w-full rounded-lg border border-white/10 bg-black/50 p-2 text-sm text-slate-100">
                            <label class="inline-flex items-center gap-2 text-sm text-slate-200">
                                <input type="checkbox" name="is_active" value="1" @checked($user->is_active) class="h-4 w-4 rounded border-white/30 bg-black/50 text-primary focus:ring-accent/60">
                                Aktif
                            </label>
                            <div class="flex items-center gap-2">
                                <button class="rounded-lg bg-primary/80 px-3 py-2 text-xs font-semibold text-black hover:bg-primary">Update</button>
                            </div>
                        </form>
                        <form action="{{ route('admin.staff.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus staf ini?');" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg border border-red-400/70 px-3 py-2 text-xs font-semibold text-red-200 hover:bg-red-500/10">Hapus</button>
                        </form>
                    </article>
                @empty
                    <p class="text-slate-300">Belum ada staf.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="rounded-2xl border border-white/10 bg-black/60 p-6 shadow-2xl shadow-black/40 backdrop-blur">
        <h2 class="text-lg font-semibold text-primary mb-4">Profil Owner</h2>
        <form action="{{ route('admin.owner.update') }}" method="POST" class="space-y-3">
            @csrf
            @method('PUT')
            <div class="grid gap-3 md:grid-cols-2">
                <label class="space-y-1 text-sm text-slate-200">
                    <span class="font-semibold">Username</span>
                    <input name="username" value="{{ old('username', $owner->username) }}" required class="w-full rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40">
                </label>
                <label class="space-y-1 text-sm text-slate-200">
                    <span class="font-semibold">Nama Lengkap</span>
                    <input name="nama_lengkap" value="{{ old('nama_lengkap', $owner->nama_lengkap) }}" required class="w-full rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40">
                </label>
            </div>
            <label class="space-y-1 text-sm text-slate-200">
                <span class="font-semibold">Password Baru (opsional)</span>
                <input type="password" name="password" class="w-full rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40" placeholder="Isi jika ingin ganti password">
            </label>
            <button class="rounded-xl bg-gradient-to-r from-primary to-accent px-5 py-3 text-sm font-semibold text-black shadow-lg shadow-primary/30 transition hover:-translate-y-0.5">Update Owner</button>
        </form>
    </div>
</section>
@endsection
