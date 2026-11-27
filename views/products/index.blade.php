@extends('layouts.app')
@section('title', 'Semua produk')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6">
    <h1 class="font-display text-3xl font-bold">Semua produk</h1>
    <p class="mt-1 text-sm text-emerald-900/70">{{ count($products) }} produk ditemukan</p>

    <form method="GET" class="mt-8 grid gap-8 lg:grid-cols-[240px_1fr]">
        <aside class="space-y-6">
            <fieldset>
                <legend class="font-semibold">Kategori</legend>
                <div class="mt-3 space-y-2">
                    @foreach ($categories as $cat)
                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="kategori[]" value="{{ $cat }}" @checked(in_array($cat, (array) request('kategori'))) class="h-4 w-4 rounded border-emerald-900/30 accent-emerald-900">
                            {{ $cat }}
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div>
                <label for="max" class="font-semibold">Harga maksimal</label>
                <select id="max" name="max" class="mt-3 w-full rounded-lg border border-emerald-900/20 px-3 py-2 text-sm">
                    <option value="">Semua harga</option>
                    @foreach ([100000, 200000, 500000] as $m)
                        <option value="{{ $m }}" @selected(request('max') == $m)>Sampai Rp{{ number_format($m, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="sort" class="font-semibold">Urutkan</label>
                <select id="sort" name="sort" class="mt-3 w-full rounded-lg border border-emerald-900/20 px-3 py-2 text-sm">
                    <option value="">Paling relevan</option>
                    <option value="terlaris" @selected(request('sort') === 'terlaris')>Terlaris</option>
                    <option value="termurah" @selected(request('sort') === 'termurah')>Harga terendah</option>
                    <option value="termahal" @selected(request('sort') === 'termahal')>Harga tertinggi</option>
                </select>
            </div>

            <input type="hidden" name="q" value="{{ request('q') }}">
            <button class="w-full rounded-full bg-emerald-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">Terapkan filter</button>
            <a href="{{ route('products.index') }}" class="block text-center text-sm font-medium text-emerald-700 hover:underline">Hapus semua filter</a>
        </aside>

        <section>
            @if (count($products))
                <div class="grid grid-cols-2 gap-4 xl:grid-cols-3">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
                {{-- Dengan Eloquent paginate(): tampilkan $products->links() di sini --}}
            @else
                <div class="rounded-2xl bg-emerald-50 p-10 text-center">
                    <p class="font-semibold">Tidak ada produk yang cocok.</p>
                    <p class="mt-1 text-sm text-emerald-900/70">Coba kurangi filter atau gunakan kata kunci lain.</p>
                    <a href="{{ route('products.index') }}" class="mt-4 inline-block rounded-full bg-emerald-900 px-5 py-2 text-sm font-semibold text-white">Lihat semua produk</a>
                </div>
            @endif
        </section>
    </form>
</div>
@endsection
