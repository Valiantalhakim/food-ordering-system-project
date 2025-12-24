@extends('layouts.admin')

@section('title', 'Register Admin')

@section('content')
<div class="mx-auto max-w-md rounded-2xl border border-white/10 bg-black/60 p-8 shadow-2xl shadow-black/40 backdrop-blur">
    <h1 class="mb-6 text-2xl font-bold text-primary">Register Admin</h1>
    <form action="{{ route('admin.register.submit') }}" method="POST" class="space-y-4">
        @csrf
        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-100">Username</label>
            <input type="text" name="username" value="{{ old('username') }}" required autofocus
                   class="w-full rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40">
            @error('username')
                <p class="text-xs text-red-300">{{ $message }}</p>
            @enderror
        </div>
        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-100">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                   class="w-full rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40">
            @error('nama_lengkap')
                <p class="text-xs text-red-300">{{ $message }}</p>
            @enderror
        </div>
        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-100">Email (opsional)</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="w-full rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40">
            @error('email')
                <p class="text-xs text-red-300">{{ $message }}</p>
            @enderror
        </div>
        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-100">Password</label>
            <input type="password" name="password" required
                   class="w-full rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40">
            @error('password')
                <p class="text-xs text-red-300">{{ $message }}</p>
            @enderror
        </div>
        <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-100">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required
                   class="w-full rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40">
        </div>
        <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-primary to-accent px-4 py-3 text-sm font-semibold text-black shadow-lg shadow-primary/30 transition hover:-translate-y-0.5">
            Register
        </button>
        <p class="text-center text-xs text-slate-400">Sudah punya akun? <a class="text-primary font-semibold" href="{{ route('admin.login') }}">Login</a></p>
    </form>
</div>
@endsection
