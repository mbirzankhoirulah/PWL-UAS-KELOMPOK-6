<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use App\Models\RiwayatStatus;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = PengajuanSurat::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis_surat')) {
            $query->where('jenis_surat', $request->jenis_surat);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->whereHas('user', function ($q) use ($cari) {
                $q->where('name', 'like', "%{$cari}%")
                    ->orWhere('nim', 'like', "%{$cari}%");
            });
        }

        $pengajuans = $query->paginate(10)->withQueryString();

        $statistik = [
            'total' => PengajuanSurat::count(),
            'diajukan' => PengajuanSurat::where('status', 'diajukan')->count(),
            'diproses' => PengajuanSurat::where('status', 'diproses')->count(),
            'selesai' => PengajuanSurat::where('status', 'selesai')->count(),
        ];

        return view('admin.dashboard', compact('pengajuans', 'statistik'));
    }

    public function show(PengajuanSurat $pengajuan)
    {
        $pengajuan->load('riwayatStatuses.pengubah', 'user');

        return view('admin.show', compact('pengajuan'));
    }

    public function proses(PengajuanSurat $pengajuan)
    {
        $pengajuan->update([
            'status' => 'diproses',
            'diproses_oleh' => Auth::id(),
        ]);

        RiwayatStatus::create([
            'pengajuan_surat_id' => $pengajuan->id,
            'status' => 'diproses',
            'catatan' => 'Pengajuan mulai diproses oleh admin.',
            'diubah_oleh' => Auth::id(),
        ]);

        return back()->with('success', 'Status diperbarui menjadi Diproses.');
    }

    public function tolak(Request $request, PengajuanSurat $pengajuan)
    {
        $validated = $request->validate([
            'catatan_admin' => ['required', 'string'],
        ]);

        $pengajuan->update([
            'status' => 'ditolak',
            'catatan_admin' => $validated['catatan_admin'],
            'diproses_oleh' => Auth::id(),
        ]);

        RiwayatStatus::create([
            'pengajuan_surat_id' => $pengajuan->id,
            'status' => 'ditolak',
            'catatan' => $validated['catatan_admin'],
            'diubah_oleh' => Auth::id(),
        ]);

        return back()->with('success', 'Pengajuan telah ditolak.');
    }

    public function setujui(Request $request, PengajuanSurat $pengajuan)
    {
        $validated = $request->validate([
            'catatan_admin' => ['nullable', 'string'],
        ]);

        $nomorSurat = $this->generateNomorSurat($pengajuan);

        $pdf = Pdf::loadView('surat.pdf', [
            'pengajuan' => $pengajuan,
            'nomor_surat' => $nomorSurat,
        ]);

        $fileName = 'surat/' . Str::slug($nomorSurat) . '.pdf';
        Storage::disk('public')->put($fileName, $pdf->output());

        $pengajuan->update([
            'status' => 'selesai',
            'catatan_admin' => $validated['catatan_admin'] ?? $pengajuan->catatan_admin,
            'nomor_surat' => $nomorSurat,
            'file_surat' => $fileName,
            'diproses_oleh' => Auth::id(),
            'tanggal_selesai' => now(),
        ]);

        RiwayatStatus::create([
            'pengajuan_surat_id' => $pengajuan->id,
            'status' => 'selesai',
            'catatan' => 'Surat telah disetujui dan diterbitkan dengan nomor ' . $nomorSurat,
            'diubah_oleh' => Auth::id(),
        ]);

        return back()->with('success', 'Surat berhasil disetujui dan diterbitkan.');
    }

    public function destroy(PengajuanSurat $pengajuan)
    {
        abort_unless(in_array($pengajuan->status, ['selesai', 'ditolak']), 403, 'Hanya surat yang sudah disetujui (selesai) atau ditolak yang dapat dihapus.');

        // Hapus file PDF surat dan file lampiran pendukung agar tidak menumpuk di storage
        if ($pengajuan->file_surat && Storage::disk('public')->exists($pengajuan->file_surat)) {
            Storage::disk('public')->delete($pengajuan->file_surat);
        }

        if ($pengajuan->file_pendukung && Storage::disk('public')->exists($pengajuan->file_pendukung)) {
            Storage::disk('public')->delete($pengajuan->file_pendukung);
        }

        // riwayat_statuses ikut terhapus otomatis lewat cascadeOnDelete pada foreign key
        $pengajuan->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Surat berhasil dihapus.');
    }

    public function downloadPdf(PengajuanSurat $pengajuan)
    {
        abort_unless($pengajuan->file_surat, 404);

        // Mengganti karakter '/' menjadi '-' agar aman saat mengunduh file
        $filename = str_replace('/', '-', $pengajuan->nomor_surat) . '.pdf';

        return Storage::disk('public')->download($pengajuan->file_surat, $filename);
    }

    public function downloadLampiran(PengajuanSurat $pengajuan)
    {
        abort_unless($pengajuan->file_pendukung && Storage::disk('public')->exists($pengajuan->file_pendukung), 404);

        // Beri nama file yang rapi saat diunduh, bukan nama acak hasil penyimpanan
        $extension = pathinfo($pengajuan->file_pendukung, PATHINFO_EXTENSION);
        $filename = 'lampiran-' . Str::slug($pengajuan->user->nim ?? $pengajuan->id) . '.' . $extension;

        return Storage::disk('public')->download($pengajuan->file_pendukung, $filename);
    }

    protected function generateNomorSurat(PengajuanSurat $pengajuan): string
    {
        $kode = match ($pengajuan->jenis_surat) {
            'aktif_kuliah' => 'SKA',
            'magang' => 'SKM',
            'rekomendasi' => 'SKR',
            default => 'SK',
        };

        $urutan = PengajuanSurat::whereNotNull('nomor_surat')->count() + 1;

        return sprintf('%03d/%s/%s', $urutan, $kode, now()->format('m/Y'));
    }
}