@extends('layouts.guest')
@section('title', 'Masuk')

@section('header')
    <h1 class="text-base font-semibold text-slate-800">Masuk ke Akun</h1>
    <p class="text-xs text-slate-500 mt-0.5">Gunakan email dan kata sandi terdaftar untuk melanjutkan</p>
@endsection

@section('content')
<form method="POST" action="{{ route('login') }}" class="space-y-5" novalidate>
    @csrf

    <div>
        <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
            class="w-full rounded-md border px-3 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}"
            placeholder="nama@kampus.ac.id">
        @error('email')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Kata Sandi</label>
        <input id="password" type="password" name="password" required
            class="w-full rounded-md border px-3 py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/30 focus:border-blue-600 transition {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-slate-300' }}"
            placeholder="Masukkan kata sandi">
        @error('password')
            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <label class="flex items-center gap-2 text-sm text-slate-600 select-none">
        <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-700 focus:ring-blue-600/30">
        Ingat saya
    </label>

    <button type="submit"
        class="w-full bg-blue-700 hover:bg-blue-800 text-white font-medium py-2.5 rounded-md text-sm transition">
        Masuk
    </button>
</form>



<div class="mt-6 rounded-md border border-slate-200 bg-slate-50 px-4 py-3">
    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-1.5">Akun Demo</p>
    <p class="text-xs text-slate-600 font-mono leading-relaxed">Admin&nbsp;&nbsp;&nbsp;&nbsp;: admin@kampus.ac.id / password</p>
    <p class="text-xs text-slate-600 font-mono leading-relaxed">Mahasiswa : mahasiswa@kampus.ac.id / password</p>
</div>
@endsection
