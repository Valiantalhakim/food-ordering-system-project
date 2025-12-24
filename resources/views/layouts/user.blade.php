<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'Food Ordering'))</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        base: '#070a06',
                        card: '#0d120c',
                        primary: '#f4c542',
                        accent: '#22c55e',
                    },
                    fontFamily: {
                        display: ['"Segoe UI"', 'ui-sans-serif', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                }
            }
        };
    </script>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    @stack('styles')
</head>
<body class="min-h-screen font-display text-slate-50"
      style="background: radial-gradient(circle at 18% 20%, rgba(244,197,66,0.08), transparent 36%), radial-gradient(circle at 82% 8%, rgba(34,197,94,0.08), transparent 32%), #070a06;">
    <header class="sticky top-0 z-20 border-b border-accent/30 bg-black/60 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-6 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="h-16 w-16 overflow-hidden rounded-xl border border-accent/40 bg-white">
                    <img src="{{ asset('images/logo-empal.jpg') }}" alt="Logo Empal Gentong Hj-Lies Uky" class="h-full w-full object-cover">
                </div>
                <div class="leading-tight">
                    <p class="text-sm uppercase tracking-[0.2em] text-primary">Empal Gentong</p>
                    <p class="text-lg font-bold text-slate-50">Hj-Lies Uky</p>
                </div>
            </a>
            <a href="{{ url('/admin') }}"
               class="inline-flex items-center gap-2 rounded-full border border-accent/60 bg-gradient-to-r from-primary to-accent px-4 py-2 text-sm font-semibold text-black shadow-lg shadow-primary/30 transition hover:-translate-y-0.5">
                Login Admin
            </a>
        </div>
    </header>

    <main class="mx-auto min-h-[80vh] max-w-6xl px-6 py-10">
        @unless (request()->routeIs('home'))
            <div class="mb-6">
                <button type="button" id="back-button" data-back-button
                    class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold text-slate-100 transition hover:-translate-y-0.5 hover:border-accent/60 hover:shadow-lg hover:shadow-accent/30">
                    <span class="text-lg">&#8592;</span>
                    Kembali
                </button>
            </div>
        @endunless
        @yield('content')
    </main>

    <script src="{{ asset('js/user.js') }}"></script>
    @stack('scripts')
</body>
</html>
