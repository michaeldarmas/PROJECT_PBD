<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MasterController extends Controller
{
    // =========================================================================
    // 1. SATUAN
    // =========================================================================
    public function satuan(Request $request)
    {
        $baris = DB::select(
            "SELECT `NO` AS no, `NAMA SATUAN` AS nama, `STATUS` AS status
             FROM v_satuan ORDER BY `NO`"
        );

        $edit = $request->filled('edit')
            ? DB::selectOne('SELECT idsatuan, nama_satuan, status FROM satuan WHERE idsatuan = ?', [(int) $request->query('edit')])
            : null;

        $nextId = (int) DB::selectOne('SELECT COALESCE(MAX(idsatuan), 0) + 1 AS id FROM satuan')->id;

        return view('master.satuan', compact('baris', 'edit', 'nextId'));
    }

    public function storeSatuan(Request $request)
    {
        $data = $request->validate([
            'idsatuan'    => 'required|integer',
            'nama_satuan' => 'required|string|max:45',
            'status'      => 'required|in:0,1',
        ]);

        try {
            DB::insert(
                'INSERT INTO satuan (idsatuan, nama_satuan, status) VALUES (?, ?, ?)',
                [(int) $data['idsatuan'], $data['nama_satuan'], (int) $data['status']]
            );
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->pesanError($e));
        }

        return redirect()->route('master.satuan')->with('pesan', 'Satuan berhasil ditambahkan.');
    }

    public function updateSatuan(Request $request, int $id)
    {
        $data = $request->validate([
            'nama_satuan' => 'required|string|max:45',
            'status'      => 'required|in:0,1',
        ]);

        try {
            DB::update(
                'UPDATE satuan SET nama_satuan = ?, status = ? WHERE idsatuan = ?',
                [$data['nama_satuan'], (int) $data['status'], $id]
            );
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->pesanError($e));
        }

        return redirect()->route('master.satuan')->with('pesan', "Satuan #{$id} berhasil diperbarui.");
    }

    public function destroySatuan(int $id)
    {
        try {
            DB::delete('DELETE FROM satuan WHERE idsatuan = ?', [$id]);
        } catch (QueryException $e) {
            return back()->with('error', $this->pesanError($e));
        }

        return redirect()->route('master.satuan')->with('pesan', "Satuan #{$id} berhasil dihapus.");
    }

    // =========================================================================
    // 2. ROLE
    // =========================================================================
    public function role(Request $request)
    {
        $baris = DB::select(
            "SELECT `NO` AS no, `NAMA ROLE` AS nama FROM v_role ORDER BY `NO`"
        );

        $edit = $request->filled('edit')
            ? DB::selectOne('SELECT idrole, nama_role FROM role WHERE idrole = ?', [(int) $request->query('edit')])
            : null;

        $nextId = (int) DB::selectOne('SELECT COALESCE(MAX(idrole), 0) + 1 AS id FROM role')->id;

        return view('master.role', compact('baris', 'edit', 'nextId'));
    }

    public function storeRole(Request $request)
    {
        $data = $request->validate([
            'idrole'    => 'required|integer',
            'nama_role' => 'required|string|max:100',
        ]);

        try {
            DB::insert(
                'INSERT INTO role (idrole, nama_role) VALUES (?, ?)',
                [(int) $data['idrole'], $data['nama_role']]
            );
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->pesanError($e));
        }

        return redirect()->route('master.role')->with('pesan', 'Role berhasil ditambahkan.');
    }

    public function updateRole(Request $request, int $id)
    {
        $data = $request->validate([
            'nama_role' => 'required|string|max:100',
        ]);

        try {
            DB::update(
                'UPDATE role SET nama_role = ? WHERE idrole = ?',
                [$data['nama_role'], $id]
            );
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->pesanError($e));
        }

        return redirect()->route('master.role')->with('pesan', "Role #{$id} berhasil diperbarui.");
    }

    public function destroyRole(int $id)
    {
        try {
            DB::delete('DELETE FROM role WHERE idrole = ?', [$id]);
        } catch (QueryException $e) {
            return back()->with('error', $this->pesanError($e));
        }

        return redirect()->route('master.role')->with('pesan', "Role #{$id} berhasil dihapus.");
    }

    // =========================================================================
    // 3. USER
    // =========================================================================
    public function user(Request $request)
    {
        $baris = DB::select(
            "SELECT `NO` AS no, `USERNAME` AS username, `ROLE` AS role
             FROM v_user ORDER BY `NO`"
        );

        $daftarRole = DB::select('SELECT idrole, nama_role FROM role ORDER BY idrole');

        $edit = $request->filled('edit')
            ? DB::selectOne('SELECT iduser, username, idrole FROM user WHERE iduser = ?', [(int) $request->query('edit')])
            : null;

        $nextId = (int) DB::selectOne('SELECT COALESCE(MAX(iduser), 0) + 1 AS id FROM user')->id;

        return view('master.user', compact('baris', 'daftarRole', 'edit', 'nextId'));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'iduser'   => 'required|integer',
            'username' => 'required|string|max:45',
            'password' => 'required|string|max:100',
            'idrole'   => 'required|integer',
        ]);

        try {
            DB::insert(
                'INSERT INTO user (iduser, username, password, idrole) VALUES (?, ?, ?, ?)',
                [(int) $data['iduser'], $data['username'], $data['password'], (int) $data['idrole']]
            );
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->pesanError($e));
        }

        return redirect()->route('master.user')->with('pesan', 'User berhasil ditambahkan.');
    }

    public function updateUser(Request $request, int $id)
    {
        $data = $request->validate([
            'username' => 'required|string|max:45',
            'password' => 'nullable|string|max:100',
            'idrole'   => 'required|integer',
        ]);

        try {
            if (!empty($data['password'])) {
                DB::update(
                    'UPDATE user SET username = ?, password = ?, idrole = ? WHERE iduser = ?',
                    [$data['username'], $data['password'], (int) $data['idrole'], $id]
                );
            } else {
                DB::update(
                    'UPDATE user SET username = ?, idrole = ? WHERE iduser = ?',
                    [$data['username'], (int) $data['idrole'], $id]
                );
            }
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->pesanError($e));
        }

        return redirect()->route('master.user')->with('pesan', "User #{$id} berhasil diperbarui.");
    }

    public function destroyUser(int $id)
    {
        try {
            DB::delete('DELETE FROM user WHERE iduser = ?', [$id]);
        } catch (QueryException $e) {
            return back()->with('error', $this->pesanError($e));
        }

        return redirect()->route('master.user')->with('pesan', "User #{$id} berhasil dihapus.");
    }

    // =========================================================================
    // 4. MARGIN PENJUALAN
    // =========================================================================
    public function margin(Request $request)
    {
        $baris = DB::select(
            "SELECT `NO` AS no, `PERSEN` AS persen, `STATUS` AS status,
                    `DIBUAT OLEH` AS dibuat_oleh, `DIBUAT` AS dibuat, `DIUBAH` AS diubah
             FROM v_margin_penjualan ORDER BY `NO`"
        );

        $daftarUser = DB::select('SELECT iduser, username FROM user ORDER BY iduser');

        $edit = $request->filled('edit')
            ? DB::selectOne(
                'SELECT idmargin_penjualan, persen, status, iduser FROM margin_penjualan WHERE idmargin_penjualan = ?',
                [(int) $request->query('edit')]
            )
            : null;

        $nextId = (int) DB::selectOne('SELECT COALESCE(MAX(idmargin_penjualan), 0) + 1 AS id FROM margin_penjualan')->id;

        return view('master.margin', compact('baris', 'daftarUser', 'edit', 'nextId'));
    }

    public function storeMargin(Request $request)
    {
        $data = $request->validate([
            'idmargin_penjualan' => 'required|integer',
            'persen'             => 'required|numeric|min:0',
            'status'             => 'required|in:0,1',
            'iduser'             => 'required|integer',
        ]);

        try {
            DB::insert(
                'INSERT INTO margin_penjualan (idmargin_penjualan, created_at, persen, status, iduser, updated_at)
                 VALUES (?, NOW(), ?, ?, ?, NOW())',
                [(int) $data['idmargin_penjualan'], (float) $data['persen'], (int) $data['status'], (int) $data['iduser']]
            );
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->pesanError($e));
        }

        return redirect()->route('master.margin')->with('pesan', 'Margin penjualan berhasil ditambahkan.');
    }

    public function updateMargin(Request $request, int $id)
    {
        $data = $request->validate([
            'persen' => 'required|numeric|min:0',
            'status' => 'required|in:0,1',
            'iduser' => 'required|integer',
        ]);

        try {
            DB::update(
                'UPDATE margin_penjualan SET persen = ?, status = ?, iduser = ?, updated_at = NOW()
                 WHERE idmargin_penjualan = ?',
                [(float) $data['persen'], (int) $data['status'], (int) $data['iduser'], $id]
            );
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->pesanError($e));
        }

        return redirect()->route('master.margin')->with('pesan', "Margin #{$id} berhasil diperbarui.");
    }

    public function destroyMargin(int $id)
    {
        try {
            DB::delete('DELETE FROM margin_penjualan WHERE idmargin_penjualan = ?', [$id]);
        } catch (QueryException $e) {
            return back()->with('error', $this->pesanError($e));
        }

        return redirect()->route('master.margin')->with('pesan', "Margin #{$id} berhasil dihapus.");
    }
}
