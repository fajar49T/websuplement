@extends('layouts.app')
@section('title', 'Keranjang')

@section('content')
@php $subtotal = collect($items)->sum(fn ($i) => $i['product']['price'] * $i['qty']); @endphp
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6">
    <h1 class="font-display text-3xl font-bold">Keranjang belanja</h1>

    @if (count($items))
    <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_360px]">
        <ul class="divide-y divide-emerald-900/10 rounded-2xl border border-emerald-900/10">
            @foreach ($items as $item)
                @php $p = $item['product']; @endphp
                <li class="flex gap-4 p-4">
                    <a href="{{ route('products.show', $p['slug']) }}" class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-emerald-50">
                        <x-bottle :tone="$p['tone']" :label="$p['label']" class="scale-75" />
                    </a>
                    <div class="flex flex-1 flex-col justify-between">
                        <div class="flex justify-between gap-4">
                            <div>
                                <h2 class="font-semibold">{{ $p['name'] }}</h2>
                                <p class="text-sm text-emerald-900/70">Rp{{ number_format($p['price'], 0, ',', '.') }}</p>
                            </div>
                            <p class="font-display font-bold">Rp{{ number_format($p['price'] * $item['qty'], 0, ',', '.') }}</p>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center rounded-full border border-emerald-900/20">
                                <button type="button" class="h-9 w-9 text-lg" aria-label="Kurangi">&minus;</button>
                                <span class="w-8 text-center text-sm font-semibold">{{ $item['qty'] }}</span>
                                <button type="button" class="h-9 w-9 text-lg" aria-label="Tambah">+</button>
                            </div>
                            <button type="button" class="text-sm font-medium text-rose-600 hover:underline">Hapus</button>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>

        <aside class="h-fit rounded-2xl bg-emerald-50 p-6">
            <h2 class="font-display text-lg font-bold">Ringkasan</h2>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between"><dt>Subtotal</dt><dd>Rp{{ number_format($subtotal, 0, ',', '.') }}</dd></div>
                <div class="flex justify-between"><dt>Ongkir</dt><dd>Dihitung di checkout</dd></div>
            </dl>
            <div class="mt-4 flex justify-between border-t border-emerald-900/15 pt-4 font-display text-lg font-bold">
                <span>Total</span><span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <a href="{{ route('checkout') }}" class="mt-5 block rounded-full bg-emerald-900 py-3 text-center font-semibold text-white hover:bg-emerald-800">Lanjut ke checkout</a>
            <a href="{{ route('products.index') }}" class="mt-3 block text-center text-sm font-medium text-emerald-700 hover:underline">Tambah produk lain</a>
        </aside>
    </div>
    @else
        <div class="mt-8 rounded-2xl bg-emerald-50 p-12 text-center">
            <p class="font-semibold">Keranjang Anda masih kosong.</p>
            <a href="{{ route('products.index') }}" class="mt-4 inline-block rounded-full bg-emerald-900 px-6 py-2.5 text-sm font-semibold text-white">Mulai belanja</a>
        </div>
    @endif
</div>
@endsection
