<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Mahasiswa | MyBioproses</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap');
        body { font-family: 'DM Sans', sans-serif; background-color: #F0F7F2; }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-sm bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
        <div class="text-center mb-8">
            <img src="{{ asset('guest_assets/img/logo-del.png') }}" alt="Logo IT Del" class="h-16 mx-auto mb-4">
            <h1 class="text-lg font-bold text-[#1A4D2E] tracking-wider uppercase">Teknik Bioproses</h1>
            <p class="text-xs text-gray-500 font-medium uppercase tracking-widest mt-1">Institut Teknologi Del</p>
        </div>

        {{-- FORM LOGIN --}}
        <form action="{{ route('mybioproses.login.submit') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Menampilkan pesan error dari AuthController --}}
            @if ($errors->any())
                <div class="bg-red-50 text-red-600 text-xs p-3 rounded-lg text-center border border-red-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username / NIM</label>
                <input type="text" name="username" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#1A4D2E] outline-none transition">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password CIS</label>
                <input type="password" name="password" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#1A4D2E] outline-none transition">
            </div>
            
            <button type="submit" class="w-full bg-[#1A4D2E] text-white py-3 rounded-lg font-bold hover:bg-[#2E7D52] transition shadow-md mt-2">
                LOGIN
            </button>
            
            <div class="text-[11px] text-gray-500 text-center italic mt-4 space-y-1">
                <p><b>" Masuk Menggunakan Akun CIS "</b></p>
                <p class="text-red-400">Selain Mahasiswa Bioproses Tidak Akan Bisa Masuk</p>
            </div>
        </form>

        <div class="mt-8 text-center border-t pt-6">
            <a href="/" class="text-sm text-gray-400 hover:text-[#1A4D2E] font-medium transition">← Kembali ke Beranda</a>
        </div>
    </div>

</body>
</html>