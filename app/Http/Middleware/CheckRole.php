<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  Array peran yang diizinkan untuk mengakses rute.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Periksa apakah pengguna sudah login
        if (!Auth::check()) {
            // Jika belum, arahkan ke halaman login
            return redirect('login');
        }

        // Ambil peran pengguna yang sedang login
        $userRole = Auth::user()->role;

        // Periksa apakah peran pengguna ada di dalam daftar peran yang diizinkan ($roles)
        if (in_array($userRole, $roles)) {
            // Jika diizinkan, lanjutkan permintaan ke controller/halaman tujuan
            return $next($request);
        }

        // Jika tidak diizinkan, hentikan akses dan tampilkan halaman error 403 (Forbidden)
        abort(403, 'ANDA TIDAK MEMILIKI AKSES KE HALAMAN INI.');
    }
}
