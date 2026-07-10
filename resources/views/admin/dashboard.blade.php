@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="mb-7">
    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 mb-1">Monitoring Pengajuan Surat</h1>
    <p class="text-sm font-medium text-slate-500">Kelola dan proses pengajuan surat keterangan mahasiswa.</p>
</div>

<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
    <div class="relative bg-white border border-slate-200 rounded-xl p-4 overflow-hidden shadow-soft hover:shadow-card hover:-translate-y-0.5 transition-all">
        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center mb-3">
            <svg viewBox="0 0 24 24" fill="none" class="w-5 h-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16v12H8l-4 4V4Z"/><path d="M8 9h8M8 12.5h5"/>
            </svg>
        </div>
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Pengajuan</p>
        <p class="text-3xl font-extrabold tracking-tight text-slate-900 mt-0.5">{{ $statistik['total'] }}</p>
    </div>
    <div class="relative bg-white border border-slate-200 rounded-xl p-4 overflow-hidden shadow-soft hover:shadow-card hover:-translate-y-0.5 transition-all">
        <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center mb-3">
            <svg viewBox="0 0 24 24" fill="none" class="w-5 h-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>
            </svg>
        </div>
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Menunggu</p>
        <p class="text-3xl font-extrabold tracking-tight text-slate-900 mt-0.5">{{ $statistik['diajukan'] }}</p>
    </div>
    <div class="relative bg-white border border-slate-200 rounded-xl p-4 overflow-hidden shadow-soft hover:shadow-card hover:-translate-y-0.5 transition-all">
        <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center mb-3">
            <svg viewBox="0 0 24 24" fill="none" class="w-5 h-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 12a9 9 0 1 1-3.5-7.13"/><path d="M21 3v6h-6"/>
            </svg>
        </div>
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Diproses</p>
        <p class="text-3xl font-extrabold tracking-tight text-slate-900 mt-0.5">{{ $statistik['diproses'] }}</p>
    </div>
    <div class="relative bg-white border border-slate-200 rounded-xl p-4 overflow-hidden shadow-soft hover:shadow-card hover:-translate-y-0.5 transition-all">
        <div class="w-9 h-9 rounded-lg bg-green-50 text-green-600 flex items-center justify-center mb-3">
            <svg viewBox="0 0 24 24" fill="none" class="w-5 h-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 6 9 17l-5-5"/>
            </svg>
        </div>
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Selesai</p>
        <p class="text-3xl font-extrabold tracking-tight text-slate-900 mt-0.5">{{ $statistik['selesai'] }}</p>
    </div>
</div>

<form method="GET" class="flex flex-wrap gap-3 mb-5">
    <div class="relative flex-1 min-w-[220px]">
        <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>
        </svg>
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama / NIM mahasiswa..."
            class="w-full rounded-lg border-slate-300 text-sm font-medium pl-9 focus:border-blue-500 focus:ring-blue-500/30">
    </div>
    <select name="status" class="rounded-lg border-slate-300 text-sm font-medium focus:border-blue-500 focus:ring-blue-500/30">
        <option value="">Semua Status</option>
        @foreach(\App\Models\PengajuanSurat::$statusLabel as $key => $label)
            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    <select name="jenis_surat" class="rounded-lg border-slate-300 text-sm font-medium focus:border-blue-500 focus:ring-blue-500/30">
        <option value="">Semua Jenis</option>
        @foreach(\App\Models\PengajuanSurat::$jenisSuratLabel as $key => $label)
            <option value="{{ $key }}" {{ request('jenis_surat') === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    <button class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold px-4 py-2 rounded-lg shadow-soft transition-colors">Filter</button>
</form>

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden overflow-x-auto shadow-soft">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-500 text-left border-b border-slate-200">
            <tr>
                <th class="px-4 py-3 font-bold text-[11px] uppercase tracking-wider">Mahasiswa</th>
                <th class="px-4 py-3 font-bold text-[11px] uppercase tracking-wider">Jenis Surat</th>
                <th class="px-4 py-3 font-bold text-[11px] uppercase tracking-wider">Tanggal Ajuan</th>
                <th class="px-4 py-3 font-bold text-[11px] uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 font-medium"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($pengajuans as $item)
            <tr class="hover:bg-slate-50/80 transition-colors">
                <td class="px-4 py-3.5 whitespace-nowrap">
                    <p class="font-bold text-slate-800">{{ $item->user->name }}</p>
                    <p class="text-xs font-medium text-slate-400">{{ $item->user->nim }}</p>
                </td>
                <td class="px-4 py-3.5 text-slate-600 font-medium whitespace-nowrap">{{ $item->jenis_surat_label }}</td>
                <td class="px-4 py-3.5 text-slate-500 font-medium whitespace-nowrap">{{ $item->created_at->format('d M Y') }}</td>
                <td class="px-4 py-3.5"><x-status-badge :status="$item->status" /></td>
                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                    <a href="{{ route('admin.show', $item) }}" class="text-blue-600 hover:text-blue-800 font-bold">Kelola →</a>
                    @if(in_array($item->status, ['selesai', 'ditolak']))
                    <form method="POST" action="{{ route('admin.destroy', $item) }}" class="inline"
                        onsubmit="return confirm('Hapus surat ini beserta file terkait? Tindakan ini tidak bisa dibatalkan.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 font-bold ml-3">Hapus</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400 font-medium">Tidak ada data pengajuan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $pengajuans->links() }}</div>
@endsection
