@extends('layouts.admin')

@section('title', 'Login Admin')

@section('content')
<div class="mx-auto max-w-md rounded-2xl border border-white/10 bg-black/60 p-8 shadow-2xl shadow-black/40 backdrop-blur">
    <div class="mb-4">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/10 bg-black/40 px-3 py-2 text-sm font-semibold text-slate-100 transition hover:-translate-y-0.5 hover:border-primary/50 hover:text-primary">
            <span class="text-lg leading-none">&larr;</span>
            <span>Kembali</span>
        </a>
    </div>
    <h1 class="mb-6 text-2xl font-bold text-primary">Login Admin</h1>
    <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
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
            <label class="text-sm font-semibold text-slate-100">Password</label>
            <input type="password" name="password" required
                   class="w-full rounded-lg border border-white/10 bg-black/50 p-3 text-sm text-slate-100 focus:border-accent/60 focus:outline-none focus:ring-1 focus:ring-accent/40">
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" id="remember" name="remember" class="h-4 w-4 rounded border-white/30 bg-black/50 text-primary focus:ring-accent/60">
            <label for="remember" class="text-sm text-slate-200">Ingat saya</label>
        </div>
        <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-primary to-accent px-4 py-3 text-sm font-semibold text-black shadow-lg shadow-primary/30 transition hover:-translate-y-0.5">
            Login
        </button>
    </form>
</div>
@endsection
