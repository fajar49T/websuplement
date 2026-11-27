@extends('layouts.app')
@section('title', 'Daftar')

@section('content')
@php $input = 'mt-1 w-full rounded-lg border border-emerald-900/20 px-3 py-2.5 text-sm focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/30'; @endphp
<div class="mx-auto max-w-md px-4 py-16">
    <h1 class="font-display text-3xl font-bold">Buat akun</h1>
    <p class="mt-1 text-sm text-emerald-900/70">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:underline">Masuk</a></p>

    <form method="POST" action="#" class="mt-8 space-y-4">
        @csrf
        <div><label for="name" class="text-sm font-medium">Nama lengkap</label><input id="name" name="name" required class="{{ $input }}"></div>
        <div><label for="email" class="text-sm font-medium">Email</label><input id="email" type="email" name="email" required class="{{ $input }}"></div>
        <div><label for="phone" class="text-sm font-medium">Nomor WhatsApp</label><input id="phone" type="tel" name="phone" class="{{ $input }}"></div>
        <div><label for="password" class="text-sm font-medium">Kata sandi</label><input id="password" type="password" name="password" required class="{{ $input }}"></div>
        <div><label for="password_confirmation" class="text-sm font-medium">Ulangi kata sandi</label><input id="password_confirmation" type="password" name="password_confirmation" required class="{{ $input }}"></div>
        <button class="w-full rounded-full bg-emerald-900 py-3 font-semibold text-white hover:bg-emerald-800">Daftar</button>
    </form>
</div>
@endsection
