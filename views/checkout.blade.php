@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
@php
    $subtotal = collect($items)->sum(fn ($i) => $i['product']['price'] * $i['qty']);
    $input = 'mt-1 w-full rounded-lg border border-emerald-900/20 px-3 py-2.5 text-sm focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/30';
@endphp
<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6">
    <h1 class="font-display text-3xl font-bold">Checkout</h1>

    <form method="POST" action="{{ route('checkout.store') }}" class="mt-8 grid gap-8 lg:grid-cols-[1fr_380px]">
        @csrf
        <div class="space-y-8">
            <section>
                <h2 class="font-display text-xl font-bold">Alamat pengiriman</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div><label for="name" class="text-sm font-medium">Nama penerima</label><input id="name" name="name" required class="{{ $input }}"></div>
                    <div><label for="phone" class="text-sm font-medium">Nomor WhatsApp</label><input id="phone" name="phone" type="tel" required class="{{ $input }}"></div>
                    <div class="sm:col-span-2"><label for="address" class="text-sm font-medium">Alamat lengkap</label><textarea id="address" name="address" rows="3" required class="{{ $input }}"></textarea></div>
                    <div><label for="city" class="text-sm font-medium">Kota/Kabupaten</label><input id="city" name="city" required class="{{ $input }}"></div>
                    <div><label for="zip" class="text-sm font-medium">Kode pos</label><input id="zip" name="zip" inputmode="numeric" class="{{ $input }}"></div>
                </div>
            </section>

            <section>
                <h2 class="font-display text-xl font-bold">Pengiriman</h2>
                <div class="mt-4 space-y-3">
                    @foreach ([['reguler', 'Reguler (2–4 hari)', 'Rp15.000'], ['express', 'Express (1 hari)', 'Rp30.000']] as $s)
                        <label class="flex cursor-pointer items-center justify-between rounded-xl border border-emerald-900/15 p-4 has-[:checked]:border-emerald-900 has-[:checked]:bg-emerald-50">
                            <span class="flex items-center gap-3"><input type="radio" name="shipping" value="{{ $s[0] }}" @checked($loop->first) class="accent-emerald-900"> {{ $s[1] }}</span>
                            <span class="text-sm font-semibold">{{ $s[2] }}</span>
                        </label>
                    @endforeach
                </div>
            </section>

            <section>
                <h2 class="font-display text-xl font-bold">Metode pembayaran</h2>
                <div class="mt-4 space-y-3">
                    @foreach (['Transfer bank (BCA, BNI, Mandiri)', 'E-wallet (GoPay, OVO, DANA)', 'Bayar di tempat (COD)'] as $m)
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-emerald-900/15 p-4 has-[:checked]:border-emerald-900 has-[:checked]:bg-emerald-50">
                            <input type="radio" name="payment" value="{{ $m }}" @checked($loop->first) class="accent-emerald-900"> {{ $m }}
                        </label>
                    @endforeach
                </div>
            </section>
        </div>

        <aside class="h-fit rounded-2xl bg-emerald-50 p-6">
            <h2 class="font-display text-lg font-bold">Pesanan Anda</h2>
            <ul class="mt-4 space-y-3 text-sm">
                @foreach ($items as $i)
                    <li class="flex justify-between gap-3">
                        <span>{{ $i['product']['name'] }} &times; {{ $i['qty'] }}</span>
                        <span class="font-medium">Rp{{ number_format($i['product']['price'] * $i['qty'], 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
            <dl class="mt-4 space-y-2 border-t border-emerald-900/15 pt-4 text-sm">
                <div class="flex justify-between"><dt>Subtotal</dt><dd>Rp{{ number_format($subtotal, 0, ',', '.') }}</dd></div>
                <div class="flex justify-between"><dt>Ongkir</dt><dd>Rp15.000</dd></div>
            </dl>
            <div class="mt-4 flex justify-between border-t border-emerald-900/15 pt-4 font-display text-lg font-bold">
                <span>Total bayar</span><span>Rp{{ number_format($subtotal + 15000, 0, ',', '.') }}</span>
            </div>
            <button class="mt-5 w-full rounded-full bg-emerald-900 py-3 font-semibold text-white hover:bg-emerald-800">Buat pesanan</button>
        </aside>
    </form>
</div>
@endsection
