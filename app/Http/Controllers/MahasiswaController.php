<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use App\Models\RiwayatStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MahasiswaController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Auth::user()->pengajuanSurats()->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuans = $query->paginate(8)->withQueryString();

        return view('mahasiswa.dashboard', compact('pengajuans'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_surat' => ['required', 'in:aktif_kuliah,magang,rekomendasi'],
            'keperluan' => ['required', 'string', 'max:255'],
            'keterangan_tambahan' => ['nullable', 'string'],
            'file_pendukung' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $path = null;
        if ($request->hasFile('file_pendukung')) {
            $path = $request->file('file_pendukung')->store('pendukung', 'public');
        }

        $pengajuan = Auth::user()->pengajuanSurats()->create([
            'jenis_surat' => $validated['jenis_surat'],
            'keperluan' => $validated['keperluan'],
            'keterangan_tambahan' => $validated['keterangan_tambahan'] ?? null,
            'file_pendukung' => $path,
            'status' => 'diajukan',
        ]);

        RiwayatStatus::create([
            'pengajuan_surat_id' => $pengajuan->id,
            'status' => 'diajukan',
            'catatan' => 'Pengajuan surat dibuat oleh mahasiswa.',
            'diubah_oleh' => Auth::id(),
        ]);

        return redirect()->route('mahasiswa.show', $pengajuan)
            ->with('success', 'Pengajuan surat berhasil dikirim. Silakan pantau statusnya di sini.');
    }

    public function show(PengajuanSurat $pengajuan)
    {
        abort_unless($pengajuan->user_id === Auth::id(), 403);

        $pengajuan->load('riwayatStatuses.pengubah');

        return view('mahasiswa.show', compact('pengajuan'));
    }

    public function download(PengajuanSurat $pengajuan)
    {
        abort_unless($pengajuan->user_id === Auth::id(), 403);
        abort_unless($pengajuan->file_surat, 404);

        // Ganti '/' menjadi '-' agar aman dari InvalidArgumentException
        $filename = str_replace('/', '-', $pengajuan->nomor_surat) . '.pdf';

        return Storage::disk('public')->download($pengajuan->file_surat, $filename);
    }

    public function downloadLampiran(PengajuanSurat $pengajuan)
    {
        // Pastikan dokumen pendukung memang milik mahasiswa yang sedang login
        abort_unless($pengajuan->user_id === Auth::id(), 403);
        abort_unless($pengajuan->file_pendukung && Storage::disk('public')->exists($pengajuan->file_pendukung), 404);

        // Beri nama file yang rapi saat diunduh, bukan nama acak hasil penyimpanan
        $extension = pathinfo($pengajuan->file_pendukung, PATHINFO_EXTENSION);
        $filename = 'lampiran-' . Str::slug($pengajuan->user->nim ?? $pengajuan->id) . '.' . $extension;

        return Storage::disk('public')->download($pengajuan->file_pendukung, $filename);
    }
}