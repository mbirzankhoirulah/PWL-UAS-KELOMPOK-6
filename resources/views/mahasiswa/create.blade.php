@extends('layouts.app')
@section('title', 'Ajukan Surat')
@section('content')
@php
    $jenisIcon = [
        'aktif_kuliah' => 'M12 3 2 8l10 5 8-4.2V15h1V8l-9-5Zm-7 8.7V15c0 1.7 3.1 4 7 4s7-2.3 7-4v-3.3l-7 3.5-7-3.5Z',
        'magang'       => 'M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2h4a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h4Zm2-2v2h2V5h-2Zm-6 9h14v-5H5v5Z',
        'rekomendasi'  => 'm12 2 2.9 6.3 6.9.7-5.2 4.7 1.5 6.8L12 17l-6.1 3.5 1.5-6.8-5.2-4.7 6.9-.7L12 2Z',
    ];
    $defaultIcon = 'M6 3h9l5 5v13a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1Zm9 0v5h5M9 13h6M9 16.5h6M9 9.5h2.5';
@endphp
<div class="max-w-2xl mx-auto">
    <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors">
        <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7M19 12H5"/></svg>
        Kembali ke daftar
    </a>

    <div class="flex items-center gap-3 mt-3 mb-6">
        <span class="w-11 h-11 rounded-xl bg-blue-700 text-white flex items-center justify-center shrink-0 shadow-soft">
            <svg viewBox="0 0 24 24" fill="none" class="w-[22px] h-[22px]" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14M5 12h14"/>
            </svg>
        </span>
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 leading-tight">Ajukan Surat Keterangan Baru</h1>
            <p class="text-sm font-medium text-slate-500">Lengkapi data di bawah ini dengan benar sebelum mengirim.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('mahasiswa.store') }}" enctype="multipart/form-data"
          class="bg-white border border-slate-200 rounded-2xl shadow-card overflow-hidden">

        {{-- Section 1 --}}
        <div class="p-6 sm:p-7 border-b border-slate-100">
            <div class="flex items-center gap-2.5 mb-4">
                <span class="w-6 h-6 rounded-full bg-slate-900 text-white text-[11px] font-extrabold flex items-center justify-center shrink-0">1</span>
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-800">Jenis Surat</h2>
            </div>
            <div class="grid sm:grid-cols-3 gap-3">
                @foreach(\App\Models\PengajuanSurat::$jenisSuratLabel as $key => $label)
                <label class="relative border-2 border-slate-200 rounded-xl p-4 text-sm cursor-pointer transition-all has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50/70 has-[:checked]:shadow-soft hover:border-slate-300 flex flex-col gap-3">
                    <input type="radio" name="jenis_surat" value="{{ $key }}" class="peer sr-only"
                        {{ old('jenis_surat') === $key ? 'checked' : '' }} required>
                    <span class="hidden peer-checked:flex absolute top-2.5 right-2.5 w-[18px] h-[18px] rounded-full bg-blue-600 text-white items-center justify-center">
                        <svg viewBox="0 0 24 24" fill="none" class="w-3 h-3" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                    </span>
                    <span class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center peer-checked:bg-blue-600 peer-checked:text-white transition-colors">
                        <svg viewBox="0 0 24 24" fill="currentColor" class="w-[18px] h-[18px]"><path d="{{ $jenisIcon[$key] ?? $defaultIcon }}"/></svg>
                    </span>
                    <span class="font-bold text-slate-700 leading-snug">{{ $label }}</span>
                </label>
                @endforeach
            </div>
        </div>

        {{-- Section 2 --}}
        <div class="p-6 sm:p-7 border-b border-slate-100 space-y-5">
            <div class="flex items-center gap-2.5">
                <span class="w-6 h-6 rounded-full bg-slate-900 text-white text-[11px] font-extrabold flex items-center justify-center shrink-0">2</span>
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-800">Detail Pengajuan</h2>
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Keperluan</label>
                <input type="text" name="keperluan" value="{{ old('keperluan') }}" required
                    placeholder="Contoh: Persyaratan pengajuan beasiswa"
                    class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500/30 text-sm font-medium">
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Keterangan Tambahan (opsional)</label>
                <textarea name="keterangan_tambahan" rows="4"
                    placeholder="Contoh: Nama perusahaan tempat magang, tujuan surat, dsb."
                    class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500/30 text-sm font-medium">{{ old('keterangan_tambahan') }}</textarea>
            </div>
        </div>

        {{-- Section 3 --}}
        <div class="p-6 sm:p-7 border-b border-slate-100">
            <div class="flex items-center gap-2.5 mb-4">
                <span class="w-6 h-6 rounded-full bg-slate-900 text-white text-[11px] font-extrabold flex items-center justify-center shrink-0">3</span>
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-800">Dokumen Pendukung <span class="text-slate-400 font-semibold normal-case tracking-normal">(opsional)</span></h2>
            </div>
            <div class="rounded-xl border-2 border-dashed border-slate-300 px-4 py-5 hover:border-blue-400 hover:bg-blue-50/30 transition-colors">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center shrink-0">
                        <svg viewBox="0 0 24 24" fill="none" class="w-[18px] h-[18px]" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 16V4m0 0 4 4m-4-4-4 4"/><path d="M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/>
                        </svg>
                    </span>
                    <input type="file" name="file_pendukung" class="w-full text-sm font-medium text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:font-bold file:text-xs file:bg-slate-800 file:text-white hover:file:bg-slate-900 file:cursor-pointer">
                </div>
            </div>
            <p class="text-xs font-medium text-slate-400 mt-2">Format PDF/JPG/PNG, maksimal 2MB.</p>
        </div>

        {{-- Footer --}}
        <div class="p-6 sm:p-7 bg-slate-50/60">
            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg text-sm shadow-soft hover:shadow-card transition-all">
                <svg viewBox="0 0 24 24" fill="none" class="w-[18px] h-[18px]" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7Z"/></svg>
                Kirim Pengajuan
            </button>
            <p class="text-center text-xs font-medium text-slate-400 mt-3">Pastikan data sudah benar. Pengajuan akan langsung diteruskan ke admin untuk diproses.</p>
        </div>
    </form>
</div>
@endsection
