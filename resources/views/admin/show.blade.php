@extends('layouts.app')
@section('title', 'Kelola Pengajuan')
@section('content')
<a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors">
    <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7M19 12H5"/></svg>
    Kembali ke daftar
</a>

<div class="grid lg:grid-cols-3 gap-6 mt-4">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-soft">
            <div class="flex items-start justify-between mb-5 gap-3 pb-5 border-b border-slate-100">
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight text-slate-900">{{ $pengajuan->jenis_surat_label }}</h1>
                    <p class="text-sm font-medium text-slate-500 mt-0.5">{{ $pengajuan->user->name }} <span class="text-slate-300">·</span> {{ $pengajuan->user->nim }} <span class="text-slate-300">·</span> {{ $pengajuan->user->prodi }}</p>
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

                {{-- DIPERBAIKI: Menggunakan route controller admin, bukan Storage::url --}}
                @if($pengajuan->file_pendukung)
                <div>
                    <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Dokumen Pendukung</dt>
                    <dd>
                        <a href="{{ route('admin.pengajuan.lampiran', $pengajuan) }}" target="_blank" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 hover:underline font-bold">
                            Lihat Dokumen →
                        </a>
                    </dd>
                </div>
                @endif

                <div>
                    <dt class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Kontak Mahasiswa</dt>
                    <dd class="text-slate-700 font-medium">{{ $pengajuan->user->email }} <span class="text-slate-300">·</span> {{ $pengajuan->user->no_hp ?? '-' }}</dd>
                </div>
            </dl>

            @if($pengajuan->status === 'selesai' && $pengajuan->file_surat)
            <div class="mt-6 bg-green-50 border border-green-200 border-l-4 border-l-green-500 rounded-xl p-4 flex flex-wrap gap-3 items-center justify-between">
                <div>
                    <p class="text-sm font-bold text-green-900">Surat telah diterbitkan</p>
                    <p class="text-xs font-semibold text-green-600 mt-0.5">Nomor: {{ $pengajuan->nomor_surat }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.pdf', $pengajuan) }}" class="bg-green-600 hover:bg-green-700 text-white text-sm font-bold px-4 py-2 rounded-lg shadow-soft transition-colors">
                        Unduh PDF
                    </a>
                    <form method="POST" action="{{ route('admin.destroy', $pengajuan) }}"
                        onsubmit="return confirm('Hapus surat yang sudah disetujui ini beserta file PDF-nya? Tindakan ini tidak bisa dibatalkan.');">
                        @csrf
                        @method('DELETE')
                        <button class="bg-white hover:bg-red-50 text-red-600 border border-red-200 text-sm font-bold px-4 py-2 rounded-lg transition-colors">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endif

            @if($pengajuan->status === 'ditolak')
            <div class="mt-6 bg-red-50 border border-red-200 border-l-4 border-l-red-500 rounded-xl p-4 flex flex-wrap gap-3 items-center justify-between">
                <div>
                    <p class="text-sm font-bold text-red-900">Pengajuan ditolak</p>
                    @if($pengajuan->catatan_admin)
                    <p class="text-xs font-semibold text-red-600 mt-0.5">Alasan: {{ $pengajuan->catatan_admin }}</p>
                    @endif
                </div>
                <div class="flex gap-2">
                    <form method="POST" action="{{ route('admin.destroy', $pengajuan) }}"
                        onsubmit="return confirm('Hapus surat yang ditolak ini? Tindakan ini tidak bisa dibatalkan.');">
                        @csrf
                        @method('DELETE')
                        <button class="bg-white hover:bg-red-50 text-red-600 border border-red-200 text-sm font-bold px-4 py-2 rounded-lg transition-colors">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>

        @if(!in_array($pengajuan->status, ['selesai', 'ditolak']))
        <div class="bg-white border border-slate-200 rounded-2xl shadow-card overflow-hidden">
            <div class="flex items-center gap-2.5 px-6 pt-6 pb-1">
                <span class="w-6 h-6 rounded-full bg-slate-900 text-white flex items-center justify-center shrink-0">
                    <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h7l-1 8 10-12h-7l1-8Z"/></svg>
                </span>
                <div>
                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-800">Tindakan</h2>
                </div>
            </div>
            <p class="text-xs font-medium text-slate-400 px-6 pb-5 -mt-1">Pilih tindakan untuk memproses pengajuan ini.</p>

            <div class="px-6 pb-6 space-y-3">
                @if($pengajuan->status === 'diajukan')
                <form method="POST" action="{{ route('admin.proses', $pengajuan) }}"
                    class="flex flex-wrap items-center gap-4 rounded-xl border border-amber-200 bg-amber-50/60 p-4">
                    @csrf
                    <span class="w-10 h-10 rounded-lg bg-amber-500 text-white flex items-center justify-center shrink-0">
                        <svg viewBox="0 0 24 24" fill="none" class="w-5 h-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3.5-7.13"/><path d="M21 3v6h-6"/></svg>
                    </span>
                    <div class="flex-1 min-w-[160px]">
                        <p class="text-sm font-bold text-amber-900">Mulai Proses</p>
                        <p class="text-xs font-medium text-amber-700/80">Tandai pengajuan sedang dikerjakan.</p>
                    </div>
                    <button class="bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold px-4 py-2 rounded-lg shadow-soft transition-colors whitespace-nowrap">
                        Mulai Proses
                    </button>
                </form>
                @endif

                <form method="POST" action="{{ route('admin.setujui', $pengajuan) }}"
                    class="rounded-xl border border-green-200 bg-green-50/60 p-4">
                    @csrf
                    <div class="flex flex-wrap items-center gap-4 mb-3">
                        <span class="w-10 h-10 rounded-lg bg-green-600 text-white flex items-center justify-center shrink-0">
                            <svg viewBox="0 0 24 24" fill="none" class="w-5 h-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                        <div class="flex-1 min-w-[160px]">
                            <p class="text-sm font-bold text-green-900">Setujui & Terbitkan</p>
                            <p class="text-xs font-medium text-green-700/80">Terbitkan surat resmi untuk mahasiswa.</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <input type="text" name="catatan_admin" placeholder="Catatan (opsional)"
                            class="flex-1 rounded-lg border-green-200 bg-white text-sm font-medium focus:border-green-500 focus:ring-green-500/30">
                        <button class="bg-green-600 hover:bg-green-700 text-white text-sm font-bold px-4 py-2 rounded-lg whitespace-nowrap shadow-soft transition-colors">
                            Setujui
                        </button>
                    </div>
                </form>

                <form method="POST" action="{{ route('admin.tolak', $pengajuan) }}"
                    class="rounded-xl border border-dashed border-red-200 bg-red-50/40 p-4">
                    @csrf
                    <div class="flex flex-wrap items-center gap-4 mb-3">
                        <span class="w-10 h-10 rounded-lg bg-red-600 text-white flex items-center justify-center shrink-0">
                            <svg viewBox="0 0 24 24" fill="none" class="w-5 h-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                        </span>
                        <div class="flex-1 min-w-[160px]">
                            <p class="text-sm font-bold text-red-900">Tolak Pengajuan</p>
                            <p class="text-xs font-medium text-red-700/80">Tindakan ini akan menghentikan proses pengajuan.</p>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <input type="text" name="catatan_admin" placeholder="Alasan penolakan (wajib diisi)" required
                            class="flex-1 rounded-lg border-red-200 bg-white text-sm font-medium focus:border-red-500 focus:ring-red-500/30">
                        <button class="bg-white hover:bg-red-600 hover:text-white text-red-600 border border-red-300 text-sm font-bold px-4 py-2 rounded-lg whitespace-nowrap transition-colors">
                            Tolak
                        </button>
                    </div>
                </form>
            </div>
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
                @if($riwayat->pengubah)
                <p class="text-xs font-medium text-slate-400 mt-0.5">oleh {{ $riwayat->pengubah->name }}</p>
                @endif
            </li>
            @endforeach
        </ol>
    </div>
</div>
@endsection
