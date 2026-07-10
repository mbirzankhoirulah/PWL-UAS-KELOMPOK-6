<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_surats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('jenis_surat', ['aktif_kuliah', 'magang', 'rekomendasi']);
            $table->string('keperluan');
            $table->text('keterangan_tambahan')->nullable();
            $table->string('file_pendukung')->nullable();
            $table->enum('status', ['diajukan', 'diproses', 'disetujui', 'ditolak', 'selesai'])
                ->default('diajukan');
            $table->text('catatan_admin')->nullable();
            $table->string('nomor_surat')->nullable();
            $table->string('file_surat')->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('tanggal_selesai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_surats');
    }
};
