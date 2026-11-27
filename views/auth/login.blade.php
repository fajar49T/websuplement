@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
@php $input = 'mt-1 w-full rounded-lg border border-emerald-900/20 px-3 py-2.5 text-sm focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-700/30'; @endphp
<div class="mx-auto max-w-md px-4 py-16">
    <h1 class="font-display text-3xl font-bold">Masuk ke akun</h1>
    <p class="mt-1 text-sm text-emerald-900/70">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:underline">Daftar</a></p>

    <form method="POST" action="#" class="mt-8 space-y-4">
        @csrf
        <div>
            <label for="email" class="text-sm font-medium">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="{{ $input }}">
            @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="text-sm font-medium">Kata sandi</label>
            <input id="password" type="password" name="password" required class="{{ $input }}">
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="accent-emerald-900"> Ingat saya</label>
        <button class="w-full rounded-full bg-emerald-900 py-3 font-semibold text-white hover:bg-emerald-800">Masuk</button>
    </form>
</div>
@endsection
