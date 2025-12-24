<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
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
</head>
<body class="min-h-screen bg-base font-display text-slate-50"
      style="background: radial-gradient(circle at 18% 20%, rgba(244,197,66,0.08), transparent 36%), radial-gradient(circle at 82% 8%, rgba(34,197,94,0.08), transparent 32%), #070a06;">
    <header class="sticky top-0 z-20 border-b border-accent/30 bg-black/70 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <div class="flex items-center gap-3">
                <div class="grid h-10 w-10 place-items-center rounded-lg bg-gradient-to-br from-primary to-accent text-sm font-bold text-black shadow-lg shadow-primary/30">
                    AD
                </div>
                <div class="leading-tight">
                    <div class="font-bold">Admin</div>
                    <div class="text-xs uppercase tracking-wide text-slate-300">Kontrol</div>
                </div>
            </div>

            <nav class="flex items-center gap-3 text-sm font-semibold text-slate-200">
                @auth
                    <a href="{{ route('admin.dashboard') }}"
                       class="rounded-lg px-3 py-2 transition hover:text-primary {{ request()->routeIs('admin.dashboard') ? 'bg-white/5 text-primary' : '' }}">
                        Home Dashboard
                    </a>
                    @if(auth()->user()->role === 'owner')
                        <a href="{{ route('admin.staff') }}"
                           class="rounded-lg px-3 py-2 transition hover:text-primary {{ request()->routeIs('admin.staff') ? 'bg-white/5 text-primary' : '' }}">
                            Kelola Staf
                        </a>
                    @endif
                    <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                        @csrf
                        <button class="rounded-lg border border-white/15 px-3 py-2 text-xs font-semibold text-slate-200 transition hover:border-red-400/70 hover:text-red-200">
                            Logout
                        </button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-6 py-10">
        @yield('content')
    </main>
</body>
</html>
