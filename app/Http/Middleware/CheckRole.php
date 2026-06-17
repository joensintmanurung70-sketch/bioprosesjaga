<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Jika user login tapi mencoba akses halaman yang bukan rolenya, 
        // arahkan ke dashboard masing-masing, bukan ke beranda '/'
        if ($user->role === 'admin_lab') {
            return redirect()->route('adminlab.dashboard')->with('error', 'Akses ditolak.');
        } elseif ($user->role === 'super_admin') {
            return redirect()->route('admin.dashboard')->with('error', 'Akses ditolak.');
        }

        return redirect('/')->with('error', 'Anda tidak memiliki akses.');
    }
}