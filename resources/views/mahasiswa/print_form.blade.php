<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; }
        .ttd-box { display: flex; justify-content: space-between; margin-top: 50px; }
        .box { width: 200px; text-align: center; }
    </style>
</head>
<body onload="window.print()">
    <h2 style="text-align:center;">FORMULIR PEMINJAMAN ALAT</h2>
    <p>NIM: {{ $request->nim }}</p>
    <p>Nama: {{ $request->nama }}</p>
    <p>Tanggal Pinjam: {{ $request->tgl_pinjam }}</p>
    <p>Tanggal Kembali: {{ $request->tgl_kembali }}</p>
    <p>Nama Alat: {{ $request->nama_alat }}</p>
    <div class="ttd-box">
        <div class="box">Peminjam<br><br><br>( {{ $request->nama }} )</div>
        <div class="box">Laboran<br><br><br>( ........................... )</div>
    </div>
</body>
</html>