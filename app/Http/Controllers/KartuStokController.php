<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('barang');
        $param  = [];
        $where  = '';

        if ($filter !== null && ctype_digit((string) $filter)) {
            $where   = 'WHERE k.idbarang = ?';
            $param[] = (int) $filter;
        } else {
            $filter = '';
        }

        $kartu = DB::select(
            "SELECT k.idkartu_stok, k.created_at, b.nama, k.jenis_transaksi,
                    k.masuk, k.keluar, k.stock, k.idtransaksi
             FROM kartu_stok k
             JOIN barang b ON b.idbarang = k.idbarang
             $where
             ORDER BY k.idkartu_stok DESC",
            $param
        );

        $daftarBarang = DB::select('SELECT idbarang, nama FROM barang ORDER BY idbarang');

        // STORED PROCEDURE cekStokBarang (di dalamnya memanggil FUNCTION hitung_stok).
        // Dipanggil paling akhir setelah query lain selesai.
        $stokSaatIni = null;
        if ($filter !== '') {
            $hasil       = DB::select('CALL cekStokBarang(?)', [(int) $filter]);
            $stokSaatIni = $hasil[0] ?? null;
        }

        return view('kartu_stok.index', compact('kartu', 'filter', 'daftarBarang', 'stokSaatIni'));
    }
}
