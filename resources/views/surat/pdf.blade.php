<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 13px; line-height: 1.6; color: #111; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 25px; }
        .kop h1 { font-size: 16px; margin: 0; }
        .kop p { margin: 0; font-size: 11px; }
        .judul { text-align: center; margin-bottom: 25px; }
        .judul h2 { text-decoration: underline; margin: 0; font-size: 14px; }
        .judul p { margin: 0; font-size: 12px; }
        table.biodata { margin: 15px 0; }
        table.biodata td { padding: 2px 8px 2px 0; vertical-align: top; }
        .isi { text-align: justify; margin: 20px 0; }
        .ttd { margin-top: 60px; width: 250px; float: right; text-align: center; }
        .ttd .nama { margin-top: 70px; font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>POLITEKNIK MANUFAKTUR NEGERI BANGKA BELITUNG</h1>
        <p>Program Studi D4 Teknologi Rekayasa Perangkat Lunak</p>
        <p>Jl. Timah Raya, Kawasan Industri Air Kantung, Sungailiat, Bangka</p>
    </div>

    <div class="judul">
        <h2>{{ strtoupper($pengajuan->jenis_surat_label) }}</h2>
        <p>Nomor: {{ $nomor_surat }}</p>
    </div>

    <div class="isi">
        <p>Yang bertanda tangan di bawah ini menerangkan bahwa:</p>

        <table class="biodata">
            <tr><td width="150">Nama</td><td>: {{ $pengajuan->user->name }}</td></tr>
            <tr><td>NIM</td><td>: {{ $pengajuan->user->nim }}</td></tr>
            <tr><td>Program Studi</td><td>: {{ $pengajuan->user->prodi }}</td></tr>
        </table>

        @if($pengajuan->jenis_surat === 'aktif_kuliah')
        <p>Adalah benar mahasiswa aktif pada semester berjalan di Politeknik Manufaktur Negeri Bangka Belitung.</p>
        @elseif($pengajuan->jenis_surat === 'magang')
        <p>Adalah benar mahasiswa yang direkomendasikan untuk melaksanakan kegiatan magang/Praktik Kerja Lapangan (PKL) sesuai dengan keterangan berikut: {{ $pengajuan->keterangan_tambahan }}.</p>
        @else
        <p>Direkomendasikan oleh pihak kampus sehubungan dengan keperluan berikut: {{ $pengajuan->keterangan_tambahan }}.</p>
        @endif

        <p>Surat ini diterbitkan untuk keperluan: <strong>{{ $pengajuan->keperluan }}</strong>.</p>
        <p>Demikian surat keterangan ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="ttd">
        <p>Sungailiat, {{ now()->translatedFormat('d F Y') }}</p>
        <p>Admin Akademik,</p>
        <p class="nama">{{ $pengajuan->admin->name ?? 'Admin Akademik' }}</p>
    </div>
</body>
</html>
