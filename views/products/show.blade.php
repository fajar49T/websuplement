@extends('layouts.app')
@section('title', $product['name'])

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6">
    <nav class="text-sm text-emerald-900/70" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:underline">Beranda</a> / <a href="{{ route('products.index') }}" class="hover:underline">Produk</a> / {{ $product['name'] }}
    </nav>

    <div class="mt-6 grid gap-10 md:grid-cols-2">
        <div class="flex h-96 items-center justify-center rounded-3xl bg-emerald-50">
            <x-bottle :tone="$product['tone']" :label="$product['label']" class="scale-[2.2]" />
        </div>

        <div>
            <p class="text-sm text-emerald-800/70">{{ $product['category'] }}</p>
            <h1 class="mt-1 font-display text-3xl font-bold sm:text-4xl">{{ $product['name'] }}</h1>
            <p class="mt-2 text-sm text-emerald-900/70">&#9733; {{ $product['rating'] }} &middot; {{ number_format($product['sold'], 0, ',', '.') }} terjual</p>

            <div class="mt-5 flex items-baseline gap-3">
                <p class="font-display text-3xl font-bold">Rp{{ number_format($product['price'], 0, ',', '.') }}</p>
                @if ($product['old_price'])
                    <p class="text-emerald-800/60 line-through">Rp{{ number_format($product['old_price'], 0, ',', '.') }}</p>
                @endif
            </div>

            <p class="mt-5 max-w-prose text-emerald-900/85">{{ $product['description'] }}</p>

            <form method="POST" action="{{ route('cart.add') }}" class="mt-7 flex flex-wrap items-center gap-4">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                <div>
                    <label for="qty" class="sr-only">Jumlah</label>
                    <input id="qty" type="number" name="qty" value="1" min="1" max="{{ $product['stock'] }}" class="w-24 rounded-full border border-emerald-900/20 px-4 py-3 text-center">
                </div>
                <button class="rounded-full bg-emerald-900 px-8 py-3 font-semibold text-white hover:bg-emerald-800">Tambah ke keranjang</button>
                <p class="text-sm text-emerald-900/70">Stok: {{ $product['stock'] }}</p>
            </form>

            <div class="mt-8 divide-y divide-emerald-900/10 border-y border-emerald-900/10">
                <details class="group py-4" open>
                    <summary class="flex cursor-pointer list-none items-center justify-between font-semibold">Komposisi <span class="transition group-open:rotate-45">+</span></summary>
                    <p class="mt-2 text-sm text-emerald-900/80">{{ $product['content'] }}</p>
                </details>
                <details class="group py-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between font-semibold">Aturan pakai <span class="transition group-open:rotate-45">+</span></summary>
                    <p class="mt-2 text-sm text-emerald-900/80">{{ $product['usage'] }}</p>
                </details>
                <details class="group py-4">
                    <summary class="flex cursor-pointer list-none items-center justify-between font-semibold">Perhatian <span class="transition group-open:rotate-45">+</span></summary>
                    <p class="mt-2 text-sm text-emerald-900/80">Tidak untuk ibu hamil atau menyusui tanpa saran dokter. Simpan di tempat sejuk dan kering, jauhkan dari jangkauan anak.</p>
                </details>
            </div>
        </div>
    </div>

    <section class="mt-16">
        <h2 class="font-display text-2xl font-bold">Produk lain yang mungkin Anda butuhkan</h2>
        <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ($related as $p) <x-product-card :product="$p" /> @endforeach
        </div>
    </section>
</div>
@endsection
