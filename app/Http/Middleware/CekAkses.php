<?php

namespace App\Http\Middleware;

use App\Support\HakAkses;
use Closure;
use Illuminate\Http\Request;

class CekAkses
{
    public function handle(Request $request, Closure $next, string $modul)
    {
        $namaRole = session('auth_user.nama_role', 'User');

        // Jika mengirim form (POST / PUT / DELETE), wajib punya izin kelola
        if (!$request->isMethod('GET')) {
            if (!HakAkses::bisaKelola($modul)) {
                return redirect()->route('dashboard')
                    ->with('error', "Akses ditolak: Role {$namaRole} hanya memiliki akses lihat pada modul ini.");
            }
            return $next($request);
        }

        // Jika membuka halaman (GET), minimal punya izin lihat
        if (!HakAkses::bisaLihat($modul)) {
            return redirect()->route('dashboard')
                ->with('error', "Akses ditolak: Role {$namaRole} tidak memiliki hak akses ke halaman tersebut.");
        }

        return $next($request);
    }
}
