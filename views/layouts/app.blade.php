<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Suplemen kesehatan asli') — SUPPLEMART</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-emerald-950 antialiased">

    <div class="bg-amber-300 px-4 py-2 text-center text-sm font-medium">
        Gratis ongkir untuk pembelian di atas Rp250.000
    </div>

    <header class="sticky top-0 z-40 border-b border-emerald-900/10 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center gap-4 px-4 py-3 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-xl font-bold tracking-tight">
                <span class="flex h-7 w-7 -rotate-45 overflow-hidden rounded-full">
                    <span class="w-1/2 bg-emerald-900"></span><span class="w-1/2 bg-amber-300"></span>
                </span>
                SUPPLEMART
            </a>

            <form action="{{ route('products.index') }}" method="GET" class="mx-auto hidden max-w-md flex-1 md:block">
                <label for="search" class="sr-only">Cari produk</label>
                <input id="search" name="q" value="{{ request('q') }}" type="search" placeholder="Cari vitamin, protein, herbal"
                       class="w-full rounded-full border border-emerald-900/20 bg-emerald-50 px-5 py-2 text-sm placeholder:text-emerald-900/50 focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/30">
            </form>

            <nav class="ml-auto hidden items-center gap-6 text-sm font-medium md:flex">
                <a href="{{ route('products.index') }}" class="hover:text-emerald-700">Produk</a>
                <a href="{{ route('home') }}#cara-pesan" class="hover:text-emerald-700">Cara pesan</a>
                <a href="{{ route('login') }}" class="hover:text-emerald-700">Masuk</a>
            </nav>

            <a href="{{ route('cart.index') }}" class="relative ml-auto rounded-full p-2 hover:bg-emerald-50 md:ml-0" aria-label="Keranjang">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.4l.4 2m0 0 1.6 8.2a1 1 0 0 0 1 .8h9.5a1 1 0 0 0 1-.76l1.45-6A1 1 0 0 0 17.4 6H4.05ZM9 19.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0Zm9 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z"/></svg>
                <span class="absolute -right-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-emerald-900 px-1 text-xs font-semibold text-white">{{ $cartCount ?? 3 }}</span>
            </a>

            <button id="menu-btn" class="rounded-full p-2 hover:bg-emerald-50 md:hidden" aria-label="Buka menu" aria-expanded="false" aria-controls="menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>

        <div id="menu" class="hidden border-t border-emerald-900/10 px-4 py-3 md:hidden">
            <form action="{{ route('products.index') }}" method="GET" class="mb-3">
                <input name="q" type="search" placeholder="Cari produk" class="w-full rounded-full border border-emerald-900/20 bg-emerald-50 px-5 py-2 text-sm">
            </form>
            <div class="flex flex-col gap-1 text-sm font-medium">
                <a href="{{ route('products.index') }}" class="rounded-lg px-3 py-2 hover:bg-emerald-50">Produk</a>
                <a href="{{ route('home') }}#cara-pesan" class="rounded-lg px-3 py-2 hover:bg-emerald-50">Cara pesan</a>
                <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 hover:bg-emerald-50">Masuk</a>
            </div>
        </div>
    </header>

    @if (session('status'))
        <div role="status" class="mx-auto mt-4 max-w-7xl px-4 sm:px-6">
            <div class="rounded-xl bg-emerald-100 px-4 py-3 text-sm font-medium text-emerald-900">{{ session('status') }}</div>
        </div>
    @endif

    <main>@yield('content')</main>

    <footer class="mt-24 bg-emerald-950 text-emerald-50">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-4">
            <div class="md:col-span-2">
                <p class="font-display text-xl font-bold">SUPPLEMART</p>
                <p class="mt-3 max-w-sm text-sm text-emerald-100/80">Sistem informasi penjualan dan pemesanan suplemen kesehatan. Semua produk terdaftar BPOM dan dikirim dengan kemasan tersegel.</p>
            </div>
            <div>
                <p class="font-semibold">Belanja</p>
                <ul class="mt-3 space-y-2 text-sm text-emerald-100/80">
                    <li><a href="{{ route('products.index') }}" class="hover:text-white">Semua produk</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-white">Keranjang</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white">Akun saya</a></li>
                </ul>
            </div>
            <div>
                <p class="font-semibold">Bantuan</p>
                <ul class="mt-3 space-y-2 text-sm text-emerald-100/80">
                    <li>WhatsApp: 0812-0000-0000</li>
                    <li>Senin–Sabtu, 08.00–17.00</li>
                    <li>halo@supplemart.test</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-5 text-center text-xs text-emerald-100/60">
            &copy; {{ date('Y') }} SUPPLEMART. Suplemen bukan pengganti obat. Konsultasikan dengan tenaga kesehatan.
        </div>
    </footer>

    <script>
        const btn = document.getElementById('menu-btn'), menu = document.getElementById('menu');
        btn.addEventListener('click', () => {
            const open = menu.classList.toggle('hidden') === false;
            btn.setAttribute('aria-expanded', open);
        });
    </script>
    @stack('scripts')
</body>
</html>
