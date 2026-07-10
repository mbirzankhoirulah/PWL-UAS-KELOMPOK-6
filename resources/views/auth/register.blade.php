@extends('layouts.guest')
@section('title', 'Daftar')

@section('header')
    <h1 class="text-base font-semibold text-slate-800">Daftar Akun Mahasiswa</h1>
    <p class="text-xs text-slate-500 mt-0.5">Lengkapi data berikut untuk membuat akun baru</p>
@endsection

@section('content')
<form method="POST" action="{{ route('register') }}" class="space-y-6" novalidate>
    @csrf

    {{-- Data Diri --}}
    <fieldset class="space-y-4">
        <legend class="text-xs font-semibold text-slate-500 uppercase tracking-wide border-b border-slate-100 pb-2 mb-4 w-full">
            Data Diri
        </legend>

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                class="w-full rounded-md border px-3 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}"
                placeholder="Nama sesuai identitas resmi">
            @error('name')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="nim" class="block text-sm font-medium text-slate-700 mb-1.5">NIM</label>
                <input id="nim" type="text" name="nim" value="{{ old('nim') }}" required
                    class="w-full rounded-md border px-3 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition {{ $errors->has('nim') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}"
                    placeholder="Nomor induk">
                @error('nim')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="no_hp" class="block text-sm font-medium text-slate-700 mb-1.5">No. HP</label>
                <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp') }}"
                    class="w-full rounded-md border px-3 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition {{ $errors->has('no_hp') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}"
                    placeholder="0812xxxxxxx">
                @error('no_hp')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="prodi" class="block text-sm font-medium text-slate-700 mb-1.5">Program Studi</label>
            <input id="prodi" type="text" name="prodi" value="{{ old('prodi') }}" required
                class="w-full rounded-md border px-3 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition {{ $errors->has('prodi') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}"
                placeholder="Contoh: Teknik Informatika">
            @error('prodi')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </fieldset>

    {{-- Akun & Keamanan --}}
    <fieldset class="space-y-4">
        <legend class="text-xs font-semibold text-slate-500 uppercase tracking-wide border-b border-slate-100 pb-2 mb-4 w-full">
            Akun &amp; Keamanan
        </legend>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                class="w-full rounded-md border px-3 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}"
                placeholder="nama@kampus.ac.id">
            @error('email')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Kata Sandi</label>
                <input id="password" type="password" name="password" required
                    class="w-full rounded-md border px-3 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}"
                    placeholder="Minimal 8 karakter">
                @error('password')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">Konfirmasi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    class="w-full rounded-md border px-3 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition {{ $errors->has('password_confirmation') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}"
                    placeholder="Ulangi kata sandi">
                @error('password_confirmation')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </fieldset>

    <button type="submit"
        class="w-full bg-blue-700 hover:bg-blue-800 text-white font-medium py-2.5 rounded-md text-sm transition">
        Daftar
    </button>
</form>

<p class="text-sm text-slate-600 text-center mt-6">
    Sudah punya akun?
    <a href="{{ route('login') }}" class="text-blue-700 font-medium hover:underline">Masuk di sini</a>
</p>
@endsection
