@extends('layouts.app')
@section('title', 'Dashboard Mahasiswa')
@section('content')
<div class="flex flex-wrap gap-4 items-center justify-between mb-7">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 mb-1">Pengajuan Surat Saya</h1>
        <p class="text-sm font-medium text-slate-500">Pantau status pengajuan surat keterangan Anda di sini.</p>
    </div>
    <a href="{{ route('mahasiswa.create') }}" class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-4 py-2.5 rounded-lg shadow-soft hover:shadow-card transition-all">
        <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
        Ajukan Surat Baru
    </a>
</div>

<div class="flex flex-wrap gap-2 mb-7">
    <a href="{{ route('mahasiswa.dashboard') }}"
       class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-colors {{ request('status') ? 'bg-white border border-slate-200 text-slate-600 hover:border-slate-300' : 'bg-blue-600 text-white shadow-soft' }}">
        Semua
    </a>
    @foreach(\App\Models\PengajuanSurat::$statusLabel as $key => $label)
        <a href="{{ route('mahasiswa.dashboard', ['status' => $key]) }}"
           class="px-3.5 py-1.5 rounded-full text-xs font-bold transition-colors {{ request('status') === $key ? 'bg-blue-600 text-white shadow-soft' : 'bg-white border border-slate-200 text-slate-600 hover:border-slate-300' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

@if($pengajuans->isEmpty())
    <div class="bg-white border-2 border-dashed border-slate-300 rounded-xl p-12 text-center">
        <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
            <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16v12H8l-4 4V4Z"/><path d="M8 9h8M8 12.5h5"/>
            </svg>
        </div>
        <p class="text-slate-500 font-semibold">Belum ada pengajuan surat.</p>
        <p class="text-slate-400 text-sm font-medium mt-0.5">Klik "Ajukan Surat Baru" untuk memulai.</p>
    </div>
@else
<div class="bg-white border border-slate-200 rounded-xl overflow-hidden overflow-x-auto shadow-soft">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-left border-b border-slate-200">
            <tr>
                <th class="px-4 py-3 font-bold text-[11px] uppercase tracking-wider">Jenis Surat</th>
                <th class="px-4 py-3 font-bold text-[11px] uppercase tracking-wider">Keperluan</th>
                <th class="px-4 py-3 font-bold text-[11px] uppercase tracking-wider">Tanggal Ajuan</th>
                <th class="px-4 py-3 font-bold text-[11px] uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 font-medium"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($pengajuans as $item)
            <tr class="hover:bg-slate-50/80 transition-colors">
                <td class="px-4 py-3.5 font-bold text-slate-800 whitespace-nowrap">{{ $item->jenis_surat_label }}</td>
                <td class="px-4 py-3.5 text-slate-600 font-medium">{{ Str::limit($item->keperluan, 40) }}</td>
                <td class="px-4 py-3.5 text-slate-500 font-medium whitespace-nowrap">{{ $item->created_at->format('d M Y') }}</td>
                <td class="px-4 py-3.5"><x-status-badge :status="$item->status" /></td>
                <td class="px-4 py-3.5 text-right">
                    <a href="{{ route('mahasiswa.show', $item) }}" class="text-blue-600 hover:text-blue-800 font-bold whitespace-nowrap">Detail →</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $pengajuans->links() }}</div>
@endif
@endsection
