<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        //  v_barang + FUNCTION hitung_stok + FUNCTION hitung_harga_jual
        $barang = DB::select(
            "SELECT v.`NO` AS id, v.`JENIS` AS jenis, v.`NAMA BARANG` AS nama,
                    v.`NAMA SATUAN` AS satuan, v.`HARGA` AS harga, v.`STATUS` AS status,
                    hitung_stok(v.`NO`)       AS stok,
                    hitung_harga_jual(v.`NO`) AS harga_jual
             FROM v_barang v
             ORDER BY v.`NO`"
        );

        $daftarSatuan = DB::select('SELECT idsatuan, nama_satuan FROM satuan ORDER BY idsatuan');

        $edit = $request->filled('edit')
            ? DB::selectOne('SELECT idbarang, jenis, nama, idsatuan, status, harga FROM barang WHERE idbarang = ?', [(int) $request->query('edit')])
            : null;

        $nextId = (int) DB::selectOne('SELECT COALESCE(MAX(idbarang), 1000) + 1 AS id FROM barang')->id;

        return view('barang.index', compact('barang', 'daftarSatuan', 'edit', 'nextId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'idbarang' => 'required|integer',
            'jenis'    => 'required|string|size:1',
            'nama'     => 'required|string|max:45',
            'idsatuan' => 'required|integer',
            'harga'    => 'required|integer|min:0',
            'status'   => 'required|in:0,1',
        ]);

        try {
            DB::insert(
                'INSERT INTO barang (idbarang, jenis, nama, idsatuan, status, harga) VALUES (?, ?, ?, ?, ?, ?)',
                [
                    (int) $data['idbarang'],
                    strtoupper($data['jenis']),
                    $data['nama'],
                    (int) $data['idsatuan'],
                    (int) $data['status'],
                    (int) $data['harga'],
                ]
            );
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->pesanError($e));
        }

        return redirect()->route('barang.index')->with('pesan', 'Barang berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'jenis'    => 'required|string|size:1',
            'nama'     => 'required|string|max:45',
            'idsatuan' => 'required|integer',
            'harga'    => 'required|integer|min:0',
            'status'   => 'required|in:0,1',
        ]);

        try {
            DB::update(
                'UPDATE barang SET jenis = ?, nama = ?, idsatuan = ?, status = ?, harga = ? WHERE idbarang = ?',
                [
                    strtoupper($data['jenis']),
                    $data['nama'],
                    (int) $data['idsatuan'],
                    (int) $data['status'],
                    (int) $data['harga'],
                    $id,
                ]
            );
        } catch (QueryException $e) {
            return back()->withInput()->with('error', $this->pesanError($e));
        }

        return redirect()->route('barang.index')->with('pesan', "Barang #{$id} berhasil diperbarui.");
    }

    public function destroy(int $id)
    {
        try {
            DB::delete('DELETE FROM barang WHERE idbarang = ?', [$id]);
        } catch (QueryException $e) {
            return back()->with('error', $this->pesanError($e));
        }

        return redirect()->route('barang.index')->with('pesan', "Barang #{$id} berhasil dihapus.");
    }
}
