@extends('layouts.app')
@section('title', 'Detail Pengajuan')
@section('content')
<a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors">
    <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7M19 12H5"/></svg>
    Kembali ke daftar
</a>

<div class="grid lg:grid-cols-3 gap-6 mt-4">
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl p-6 shadow-soft h-fit">
        <div class="flex items-start justify-between mb-5 gap-3 pb-5 border-b border-slate-100">
            <div>
                <h1 class="text-xl font-extrabold tracking-tight text-slate-900">{{ $pengajuan->jenis_surat_label }}</h1>
                <p class="text-sm font-medium text-slate-500 mt-0.5">Diajukan pada {{ $pengajuan->created_at->format('d M Y, H:i') }}</p>
            </div>
            <x-status-badge :status="$pengajuan->status" />
        </div>

        <dl class="space-y-4 text-sm">
            <div>
                <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Keperluan</dt>
                <dd class="text-slate-800 font-semibold">{{ $pengajuan->keperluan }}</dd>
            </div>
            @if($pengajuan->keterangan_tambahan)
            <div>
                <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Keterangan Tambahan</dt>
                <dd class="text-slate-700 font-medium">{{ $pengajuan->keterangan_tambahan }}</dd>
            </div>
            @endif
            @if($pengajuan->file_pendukung)
            <div>
                <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Dokumen Pendukung</dt>
                <dd><a href="{{ route('mahasiswa.pengajuan.lampiran', $pengajuan) }}" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline font-bold">
    Lihat Dokumen →</a></dd>
            </div>
            @endif
            @if($pengajuan->catatan_admin)
            <div>
                <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Catatan Admin</dt>
                <dd class="text-slate-700 font-medium">{{ $pengajuan->catatan_admin }}</dd>
            </div>
            @endif
        </dl>

        @if($pengajuan->status === 'selesai' && $pengajuan->file_surat)
        <div class="mt-6 bg-green-50 border border-green-200 border-l-4 border-l-green-500 rounded-xl p-4 flex flex-wrap gap-3 items-center justify-between">
            <div>
                <p class="text-sm font-bold text-green-900">Surat Anda telah terbit</p>
                <p class="text-xs font-semibold text-green-600 mt-0.5">Nomor: {{ $pengajuan->nomor_surat }}</p>
            </div>
            <a href="{{ route('mahasiswa.download', $pengajuan) }}" class="bg-green-600 hover:bg-green-700 text-white text-sm font-bold px-4 py-2 rounded-lg shadow-soft transition-colors">
                Unduh PDF
            </a>
        </div>
        @endif
    </div>

    <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-soft h-fit">
        <h2 class="text-[13px] font-extrabold uppercase tracking-wider text-slate-700 mb-5">Riwayat Status</h2>
        <ol class="relative border-s-2 border-slate-200 ms-2 space-y-6">
            @foreach($pengajuan->riwayatStatuses as $riwayat)
            <li class="ms-4">
                <div class="absolute w-3 h-3 bg-blue-600 rounded-full mt-1.5 -start-[7px] ring-4 ring-blue-100"></div>
                <time class="text-xs font-semibold text-slate-400">{{ $riwayat->created_at->format('d M Y, H:i') }}</time>
                <p class="text-sm font-bold text-slate-800 mt-0.5">{{ \App\Models\PengajuanSurat::$statusLabel[$riwayat->status] ?? $riwayat->status }}</p>
                @if($riwayat->catatan)
                <p class="text-xs font-medium text-slate-500 mt-0.5">{{ $riwayat->catatan }}</p>
                @endif
            </li>
            @endforeach
        </ol>
    </div>
</div>
@endsection
