<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Food Ordering') }}</title>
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
<body class="min-h-screen font-display text-slate-50"
      style="background: radial-gradient(circle at 18% 20%, rgba(244,197,66,0.08), transparent 36%), radial-gradient(circle at 82% 8%, rgba(34,197,94,0.08), transparent 32%), #070a06;">
    <div class="mx-auto flex min-h-screen max-w-5xl flex-col items-center justify-center px-6 py-12 text-center">
        <div class="mb-8 inline-flex items-center gap-3 rounded-full border border-accent/40 bg-white/5 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-primary">
            Food Ordering
            <span class="h-1 w-1 rounded-full bg-accent"></span>
            Ready
        </div>
        <h1 class="text-4xl font-bold leading-tight md:text-5xl">
            Pesan cepat, rasa mantap.<br class="hidden md:block"> Kuning, hijau, hitam jadi identitas baru.
        </h1>
        <p class="mt-4 max-w-2xl text-lg text-slate-300">
            Nikmati pengalaman pesan makanan yang praktis untuk dine in maupun take away. Mulai jelajahi menu favoritmu sekarang.
        </p>
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ url('/') }}"
               class="rounded-xl bg-gradient-to-r from-primary to-accent px-6 py-3 font-semibold text-black shadow-lg shadow-primary/30 transition hover:-translate-y-0.5">
                Ke Beranda
            </a>
            <a href="{{ route('menu') }}"
               class="rounded-xl border border-accent/60 bg-white/5 px-6 py-3 font-semibold text-slate-100 transition hover:-translate-y-0.5 hover:shadow-lg hover:shadow-accent/30">
                Lihat Menu
            </a>
        </div>
    </div>
</body>
</html>
