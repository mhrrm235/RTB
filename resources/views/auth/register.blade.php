@extends('layouts.app')

@section('title', 'Daftar Pelanggan — Rudi Tirta Broiler')

@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-stone-200 p-8 shadow-sm">
        <h1 class="text-2xl font-bold text-stone-900 text-center">Daftar Akun Pelanggan</h1>
        <p class="text-xs text-stone-500 text-center mt-1">Nikmati kemudahan pemesanan ayam filet secara online.</p>

        <form method="POST" action="{{ route('register.proses') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border-stone-300 text-sm">
                @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" required class="w-full rounded-xl border-stone-300 text-sm">
                    @error('username') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nomor Telepon</label>
                    <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon') }}" required class="w-full rounded-xl border-stone-300 text-sm">
                    @error('nomor_telepon') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border-stone-300 text-sm">
                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Alamat Lengkap</label>
                <textarea name="alamat" rows="2" required class="w-full rounded-xl border-stone-300 text-sm">{{ old('alamat') }}</textarea>
                @error('alamat') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Kata Sandi</label>
                    <input type="password" name="password" required class="w-full rounded-xl border-stone-300 text-sm">
                    @error('password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Konfirmasi Sandi</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-xl border-stone-300 text-sm">
                </div>
            </div>

            <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-sm">
                Daftar Sekarang
            </button>
        </form>
    </div>
</div>
@endsection
