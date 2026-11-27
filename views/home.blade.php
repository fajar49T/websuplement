@extends('layouts.app')
@section('title', 'Suplemen kesehatan asli, pesan tanpa ribet')

@section('content')
{{-- Hero --}}
<section class="overflow-hidden bg-emerald-950 text-white">
    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 py-16 sm:px-6 md:grid-cols-2 md:py-24">
        <div>
            <h1 class="font-display text-4xl font-bold leading-[1.05] tracking-tight sm:text-6xl">Suplemen asli, dipesan dalam satu menit.</h1>
            <p class="mt-5 max-w-md text-lg text-emerald-100/85">Vitamin, mineral, protein, dan herbal terdaftar BPOM. Pilih, bayar, dan pantau pesanan dari satu tempat.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}" class="rounded-full bg-amber-300 px-6 py-3 font-semibold text-emerald-950 hover:bg-amber-200">Belanja sekarang</a>
                <a href="#cara-pesan" class="rounded-full border border-white/30 px-6 py-3 font-semibold hover:bg-white/10">Lihat cara pesan</a>
            </div>
        </div>

        {{-- Kapsul dekoratif --}}
        <div class="relative mx-auto h-72 w-full max-w-md sm:h-96" aria-hidden="true">
            <div class="absolute left-2 top-6 flex h-14 w-36 rotate-[28deg] overflow-hidden rounded-full"><span class="w-1/2 bg-amber-300"></span><span class="w-1/2 bg-white"></span></div>
            <div class="absolute right-0 top-2 flex h-12 w-32 -rotate-[24deg] overflow-hidden rounded-full"><span class="w-1/2 bg-emerald-400"></span><span class="w-1/2 bg-emerald-100"></span></div>
            <div class="absolute bottom-10 left-0 flex h-12 w-32 -rotate-[10deg] overflow-hidden rounded-full"><span class="w-1/2 bg-sky-400"></span><span class="w-1/2 bg-white"></span></div>
            <div class="absolute bottom-2 right-6 flex h-16 w-40 rotate-[40deg] overflow-hidden rounded-full"><span class="w-1/2 bg-rose-400"></span><span class="w-1/2 bg-amber-300"></span></div>
            <x-bottle tone="amber" label="VIT C" class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 scale-[1.9]" />
        </div>
    </div>
</section>

{{-- Kategori --}}
<section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6">
    <h2 class="font-display text-2xl font-bold">Belanja sesuai kebutuhan</h2>
    <div class="mt-5 flex flex-wrap gap-3">
        @foreach ($categories as $cat)
            <a href="{{ route('products.index', ['kategori' => [$cat]]) }}"
               class="rounded-full border border-emerald-900/20 px-5 py-2.5 text-sm font-semibold hover:border-emerald-900 hover:bg-emerald-900 hover:text-white">{{ $cat }}</a>
        @endforeach
    </div>
</section>

{{-- Terlaris --}}
<section class="mx-auto max-w-7xl px-4 pt-14 sm:px-6">
    <div class="flex items-end justify-between">
        <h2 class="font-display text-2xl font-bold">Paling sering dipesan</h2>
        <a href="{{ route('products.index', ['sort' => 'terlaris']) }}" class="text-sm font-semibold text-emerald-700 hover:underline">Lihat semua</a>
    </div>
    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($featured as $product)
            <x-product-card :product="$product" />
        @endforeach
    </div>
</section>

{{-- Jaminan --}}
<section class="mx-auto mt-14 grid max-w-7xl gap-4 px-4 sm:px-6 md:grid-cols-3">
    <div class="rounded-2xl bg-emerald-50 p-6">
        <h3 class="font-display text-lg font-bold">Terdaftar BPOM</h3>
        <p class="mt-2 text-sm text-emerald-900/80">Setiap produk punya nomor izin edar yang bisa dicek di halaman detail.</p>
    </div>
    <div class="rounded-2xl bg-amber-100 p-6">
        <h3 class="font-display text-lg font-bold">Kemasan tersegel</h3>
        <p class="mt-2 text-sm text-emerald-900/80">Dikirim langsung dari gudang kami, dengan tanggal kedaluwarsa minimal 12 bulan.</p>
    </div>
    <div class="rounded-2xl bg-emerald-50 p-6">
        <h3 class="font-display text-lg font-bold">Tanya apoteker</h3>
        <p class="mt-2 text-sm text-emerald-900/80">Bingung memilih dosis? Chat WhatsApp kami di jam kerja.</p>
    </div>
</section>

{{-- Cara pesan (urutan langkah nyata) --}}
<section id="cara-pesan" class="mx-auto max-w-7xl scroll-mt-24 px-4 pt-14 sm:px-6">
    <h2 class="font-display text-2xl font-bold">Cara memesan</h2>
    <ol class="mt-6 grid gap-4 md:grid-cols-4">
        @foreach ([['Pilih produk', 'Cari berdasarkan kategori atau nama, lalu tambahkan ke keranjang.'], ['Isi alamat', 'Masukkan alamat dan pilih jasa pengiriman.'], ['Bayar', 'Transfer bank, e-wallet, atau bayar di tempat.'], ['Pantau pesanan', 'Status pesanan diperbarui sampai barang tiba.']] as $i => $step)
            <li class="rounded-2xl border border-emerald-900/10 p-5">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-900 text-sm font-bold text-white">{{ $i + 1 }}</span>
                <h3 class="mt-3 font-semibold">{{ $step[0] }}</h3>
                <p class="mt-1 text-sm text-emerald-900/80">{{ $step[1] }}</p>
            </li>
        @endforeach
    </ol>
</section>
@endsection
