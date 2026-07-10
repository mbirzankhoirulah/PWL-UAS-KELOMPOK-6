<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanSurat extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jenis_surat',
        'keperluan',
        'keterangan_tambahan',
        'file_pendukung',
        'status',
        'catatan_admin',
        'nomor_surat',
        'file_surat',
        'diproses_oleh',
        'tanggal_selesai',
    ];

    protected $casts = [
        'tanggal_selesai' => 'datetime',
    ];

    public static array $jenisSuratLabel = [
        'aktif_kuliah' => 'Surat Keterangan Aktif Kuliah',
        'magang' => 'Surat Keterangan Magang/PKL',
        'rekomendasi' => 'Surat Rekomendasi',
    ];

    public static array $statusLabel = [
        'diajukan' => 'Diajukan',
        'diproses' => 'Diproses',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'selesai' => 'Selesai',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function riwayatStatuses()
    {
        return $this->hasMany(RiwayatStatus::class)->orderBy('created_at');
    }

    public function getJenisSuratLabelAttribute()
    {
        return self::$jenisSuratLabel[$this->jenis_surat] ?? $this->jenis_surat;
    }

    public function getStatusLabelAttribute()
    {
        return self::$statusLabel[$this->status] ?? $this->status;
    }
}
