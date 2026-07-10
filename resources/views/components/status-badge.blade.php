@props(['status'])
@php
    $map = [
        'diajukan' => ['bg-slate-100 text-slate-600 ring-slate-300', 'bg-slate-500'],
        'diproses' => ['bg-amber-50 text-amber-700 ring-amber-300', 'bg-amber-500'],
        'disetujui' => ['bg-blue-50 text-blue-700 ring-blue-300', 'bg-blue-500'],
        'ditolak' => ['bg-red-50 text-red-700 ring-red-300', 'bg-red-500'],
        'selesai' => ['bg-green-50 text-green-700 ring-green-300', 'bg-green-500'],
    ];
    $label = \App\Models\PengajuanSurat::$statusLabel[$status] ?? $status;
    [$class, $dot] = $map[$status] ?? ['bg-slate-100 text-slate-600 ring-slate-300', 'bg-slate-500'];
@endphp
<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wide ring-1 ring-inset {{ $class }}">
    <span class="w-1.5 h-1.5 rounded-full {{ $dot }}"></span>
    {{ $label }}
</span>
