<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        // VIEW v_vendor
        $vendor = DB::select(
            "SELECT `NO` AS no, `NAMA VENDOR` AS nama, `BADAN HUKUM` AS badan_hukum, `STATUS` AS status
             FROM v_vendor ORDER BY `NO`"
        );

        $edit = $request->filled('edit')
            ? DB::selectOne('SELECT idvendor, nama_vendor, badan_hukum, status FROM vendor WHERE idvendor = ?', [(int) $request->query('edit')])
            : null;

        $nextId = (int) DB::selectOne('SELECT COALESCE(MAX(idvendor), 110) + 1 AS id FROM vendor')->id;

        return view('vendor.index', compact('vendor', 'edit', 'nextId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'idvendor'    => 'required|integer',
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:P,C',
            'status'      => 'required|in:0,1',
        ]);

        try {
            // STORED PROCEDURE tambahVendor
            DB::statement('CALL tambahVendor(?, ?, ?, ?)', [
                (int) $data['idvendor'],
                $data['nama_vendor'],
                $data['badan_hukum'],
                (string) $data['status'],
            ]);
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->pesanError($e));
        }

        return redirect()->route('vendor.index')->with('pesan', 'Vendor berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|in:P,C',
            'status'      => 'required|in:0,1',
        ]);

        try {
            DB::update(
                'UPDATE vendor SET nama_vendor = ?, badan_hukum = ?, status = ? WHERE idvendor = ?',
                [$data['nama_vendor'], $data['badan_hukum'], (string) $data['status'], $id]
            );
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->pesanError($e));
        }

        return redirect()->route('vendor.index')->with('pesan', "Vendor #{$id} berhasil diperbarui.");
    }

    public function destroy(int $id)
    {
        try {
            DB::delete('DELETE FROM vendor WHERE idvendor = ?', [$id]);
        } catch (QueryException $e) {
            return back()->with('error', $this->pesanError($e));
        }

        return redirect()->route('vendor.index')->with('pesan', "Vendor #{$id} berhasil dihapus.");
    }
}
