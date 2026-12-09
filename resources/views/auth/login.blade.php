@extends('layouts.app')

@section('title', 'Masuk — Rudi Tirta Broiler')

@section('content')
<div class="max-w-md mx-auto px-4 py-14">
    <div class="bg-white rounded-2xl border border-stone-200 p-8 shadow-sm">
        <h1 class="text-2xl font-bold text-stone-900 text-center">Masuk Akun</h1>
        <p class="text-xs text-stone-500 text-center mt-1">Rudi Tirta Broiler — Penjualan Ayam Filet</p>

        <form method="POST" action="{{ route('login.proses') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Username atau Email</label>
                <input type="text" name="login" value="{{ old('login') }}" required autofocus
                    class="w-full rounded-xl border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                @error('login') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Kata Sandi</label>
                <input type="password" name="password" required
                    class="w-full rounded-xl border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm">
                Masuk
            </button>
        </form>

        <p class="text-xs text-center text-stone-600 mt-5">
            Belum punya akun? <a href="{{ route('register') }}" class="text-amber-600 font-semibold hover:underline">Daftar Pelanggan</a>
        </p>
    </div>
</div>
@endsection
