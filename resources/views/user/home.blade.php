@extends('layouts.user')

@section('title', 'Beranda')

@section('content')
<section class="relative left-1/2 right-1/2 w-screen -ml-[50vw] -mr-[50vw] overflow-hidden rounded-none border-y border-white/10 bg-black/70 shadow-2xl shadow-black/50 md:rounded-none" data-slider>
    <div class="slider-track flex transition-transform duration-500 ease-in-out">
        @foreach($slides as $slide)
            <div class="slide relative min-w-full h-[80vh] min-h-[420px]">
                <div class="absolute inset-0">
                    <img class="h-full w-full object-cover" src="{{ $slide['gambar'] }}" alt="{{ $slide['judul'] }}">
                    <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/50 to-black/30"></div>
                </div>
                <div class="relative z-10 flex h-full items-center px-8 py-10 md:px-14">
                    <div class="max-w-2xl space-y-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary">Selamat Datang</p>
                        <h1 class="text-3xl font-bold leading-tight md:text-4xl">
                            Pesan Makanan Favoritmu, Take Away atau Dine In
                        </h1>
                        <p class="text-slate-200">{{ $slide['judul'] }} — {{ $slide['deskripsi'] }}</p>
                        <div>
                            <a class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-primary to-accent px-6 py-3 font-semibold text-black shadow-lg shadow-primary/30 transition hover:-translate-y-0.5 hover:shadow-accent/30"
                               href="{{ route('menu') }}">
                                Pesan Sekarang
                            </a>
                        </div>
                        <div class="flex items-center gap-2 text-sm text-slate-200">
                            <span class="inline-block h-2 w-2 rounded-full bg-accent"></span>
                            Buka setiap hari 10.00 - 22.00
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="slider-dots absolute bottom-5 left-1/2 flex -translate-x-1/2 gap-2">
        @foreach($slides as $index => $slide)
            <button class="dot-btn h-3 w-3 rounded-full border border-white/30 bg-white/10 transition"></button>
        @endforeach
    </div>
</section>
@endsection
