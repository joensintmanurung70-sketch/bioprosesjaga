<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\RedirectResponse;

class AuthController extends Controller
{
    /**
     * MENAMPILKAN HALAMAN LOGIN ADMIN
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectUserByRole(Auth::user());
        }
        return view('admin.login');
    }

    /**
     * PROSES LOGIN ADMIN
     */
public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'role' => 'required'
    ]);

    $credentials = $request->only('email', 'password');

    // Cek apakah user ada dan rolenya sesuai
    if (Auth::attempt($credentials)) {
        $user = Auth::user();

        if ($user->role === $request->role) {
            return redirect()->intended('/admin/dashboard')->with('success', 'Login berhasil!');
        } else {
            Auth::logout();
            return back()->with('error', 'Role yang dipilih tidak sesuai dengan akun Anda.');
        }
    }

    return back()->with('error', 'Email atau password salah.');
}

    /**
     * MENAMPILKAN HALAMAN LOGIN MAHASISWA
     */
    public function showLoginMahasiswa()
    {
        if (session()->has('user_type') && session('user_type') === 'mahasiswa') {
            return redirect('/dashboard-mahasiswa');
        }
        return view('guest.mybioproses');
    }

    /**
     * PROSES LOGIN MAHASISWA (INTEGRASI API CIS)
     */
    public function loginMahasiswa(Request $request)
    {
        $request->validate(['username' => 'required', 'password' => 'required']);

        try {
            $response = Http::withoutVerifying()->asForm()->post('https://cis-dev.del.ac.id/api/jwt-api/do-auth', [
                'username' => $request->username,
                'password' => $request->password,
            ]);

            if ($response->successful()) {
                $user = $response->json(); 
                $request->session()->put([
                    'user_data' => [
                        'nim'   => $request->username,
                        'nama'  => $user['nama'] ?? 'Mahasiswa', 
                        'prodi' => $user['prodi'] ?? 'Teknik Bioproses'
                    ],
                    'user_type' => 'mahasiswa'
                ]);

                return redirect('/dashboard-mahasiswa')->with('success', 'Selamat datang, ' . ($user['nama'] ?? 'Mahasiswa') . '!');
            }
            return back()->with('error', 'Login gagal: Username atau Password salah.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal terhubung ke sistem CIS.');
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->flush(); 
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Selalu redirect ke beranda setelah logout
        return redirect('/')->with('success', 'Anda telah berhasil logout.');
    }

    private function redirectUserByRole($user): RedirectResponse
    {
        return redirect()->intended('/admin/dashboard');
    }
}