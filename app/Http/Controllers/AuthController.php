<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\RedirectResponse;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectUserByRole(Auth::user());
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required' 
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();

            // Pengecekan ketat: Role user di DB harus sama dengan yang dipilih di form
            if ($user->role === $request->role) {
                return $this->redirectUserByRole($user);
            }

            // Jika role tidak cocok, paksa logout agar tidak tercampur sesi
            Auth::logout();
            $request->session()->invalidate();
            return back()->with('error', 'Akses tidak sesuai dengan role akun Anda.');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    private function redirectUserByRole($user)
    {
        if ($user->role === 'admin_lab') {
            return redirect()->route('adminlab.dashboard');
        } elseif ($user->role === 'super_admin') {
            return redirect()->route('admin.dashboard');
        }
        
        Auth::logout();
        return redirect('/login')->with('error', 'Role tidak valid.');
    }

    /**
     * LOGIN MAHASISWA
     */
    public function showLoginMahasiswa()
    {
        if (session()->has('user_type') && session('user_type') === 'mahasiswa') {
            return redirect()->route('mahasiswa.dashboard');
        }
        return view('guest.mybioproses');
    }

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
                return redirect()->route('mahasiswa.dashboard')->with('success', 'Selamat datang!');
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

        return redirect('/')->with('success', 'Anda telah berhasil logout.');
    }
}