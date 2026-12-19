<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('auth_user')) {
            return redirect()->route('dashboard');
        }

        $daftarRole = DB::select('SELECT idrole, nama_role FROM role ORDER BY idrole');
        $akunDemo   = DB::select(
            "SELECT u.username, u.password, u.idrole, r.nama_role
             FROM user u
             JOIN role r ON r.idrole = u.idrole
             ORDER BY u.idrole, u.iduser"
        );

        return view('auth.login', compact('daftarRole', 'akunDemo'));
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'idrole'   => 'required|integer',
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'required' => ':attribute wajib diisi.',
        ], [
            'idrole'   => 'Role',
            'username' => 'Username',
            'password' => 'Password',
        ]);

        // Ambil user + nama role menggunakan Raw SQL
        $user = DB::selectOne(
            "SELECT u.iduser, u.username, u.password, u.idrole, r.nama_role
             FROM user u
             JOIN role r ON r.idrole = u.idrole
             WHERE u.username = ? AND u.idrole = ?",
            [$data['username'], (int) $data['idrole']]
        );

        if ($user === null || $user->password !== $data['password']) {
            return back()->withInput()->with('error', 'Username, password, atau role yang dipilih tidak sesuai.');
        }

        $request->session()->regenerate();
        session([
            'auth_user' => [
                'iduser'    => (int) $user->iduser,
                'username'  => $user->username,
                'idrole'    => (int) $user->idrole,
                'nama_role' => $user->nama_role,
            ],
        ]);

        return redirect()->route('dashboard')
            ->with('pesan', "Selamat datang, {$user->username} ({$user->nama_role})!");
    }

    public function logout(Request $request)
    {
        $request->session()->forget('auth_user');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('pesan', 'Anda berhasil logout dari sistem.');
    }
}
