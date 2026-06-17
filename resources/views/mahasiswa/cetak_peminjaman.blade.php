<!DOCTYPE html>
<html>
<head>
    <title>Formulir Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; }
        .header { text-align: center; border-bottom: 2px solid #000; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>FORMULIR PEMINJAMAN ALAT LABORATORIUM</h2>
    </div>
    
    @if(isset($data))
        <p>Nama: {{ $data['nama'] }}</p>
        <p>NIM: {{ $data['nim'] }}</p>
        <p>Alat: {{ $data['nama_alat'] }}</p>
        <p>Tanggal Pinjam: {{ $data['tgl_pinjam'] }}</p>
        <p>Tanggal Kembali: {{ $data['tgl_kembali'] }}</p>
    @else
        <p style="color:red;">Data tidak ditemukan. Pastikan Anda mengakses halaman ini melalui tombol submit form.</p>
    @endif
    
    <br><br>
    <button onclick="window.print()">Print Formulir</button>
    <a href="{{ route('mahasiswa.dashboard') }}" style="margin-left:10px;">Kembali</a>
</body>
</html>