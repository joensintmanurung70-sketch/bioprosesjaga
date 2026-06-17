<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Izin Peminjaman Alat Lab</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; color: #333; line-height: 1.6; }
        .header { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 30px; }
        .header h2 { margin: 0; text-transform: uppercase; }
        .header p { margin: 5px 0 0 0; font-size: 14px; }
        .content table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .content table td { padding: 10px; border: 1px solid #ddd; }
        .content table td.label { font-weight: bold; width: 30%; background-color: #f9f9f9; }
        .footer-sign { margin-top: 50px; width: 100%; display: flex; justify-content: space-between; }
        .signature { text-align: center; width: 40%; }
        .signature p { margin-bottom: 70px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background-color: #28a745; color: white; border: none; cursor: pointer; font-weight: bold;">Cetak Surat / Simpan PDF</button>
    </div>

    <div class="header">
        <h2>Institut Teknologi Del</h2>
        <h2>Laboratorium Teknik Bioproses</h2>
        <p>Jl. Sisingamangaraja, Desa Sitoluama, Kecamatan Laguboti, Toba, Sumatera Utara</p>
    </div>

    <h3 style="text-align: center; text-transform: uppercase;">Surat Izin Peminjaman Alat Laboratorium</h3>
    <p>Diberikan izin penggunaan alat laboratorium kepada mahasiswa di bawah ini:</p>

    <div class="content">
        <table>
            <tr>
                <td class="label">Nama Mahasiswa</td>
                <td>{{ $borrowing->nama_mahasiswa }}</td>
            </tr>
            <tr>
                <td class="label">Nama Alat</td>
                <td>{{ $borrowing->nama_alat }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Peminjaman</td>
                <td>{{ \Carbon\Carbon::parse($row->tgl_pinjam)->format('d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Pengembalian</td>
                <td>{{ \Carbon\Carbon::parse($row->tgl_kembali)->format('d F Y') }}</td>
            </tr>
            <tr>
                <td class="label">Status Berkas</td>
                <td style="color: green; font-weight: bold; text-transform: uppercase;">{{ $borrowing->status }}</td>
            </tr>
        </table>
    </div>

    <p style="margin-top: 30px;">Surat izin ini sah dikeluarkan sistem dan telah disetujui secara digital oleh Kepala / Admin Laboratorium Teknik Bioproses IT Del.</p>

    <div class="footer-sign">
        <div class="signature">
            <p>Pemohon (Mahasiswa),</p>
            <strong>({{ $borrowing->nama_mahasiswa }})</strong>
        </div>
        <div class="signature">
            <p>Mengetahui,<br>Admin Laboratorium</p>
            <strong>(Admin Lab Bioproses)</strong>
        </div>
    </div>

    <script>
        // Otomatis memicu pop-up print cetak saat halaman dimuat
        window.onload = function() { window.print(); }
    </script>
</body>
</html>