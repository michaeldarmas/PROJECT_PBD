<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $ringkas = DB::selectOne(
            "SELECT (SELECT COUNT(*) FROM barang)     AS barang,
                    (SELECT COUNT(*) FROM vendor)     AS vendor,
                    (SELECT COUNT(*) FROM pengadaan)  AS pengadaan,
                    (SELECT COUNT(*) FROM penerimaan) AS penerimaan,
                    (SELECT COUNT(*) FROM penjualan)  AS penjualan,
                    (SELECT COUNT(*) FROM retur)      AS retur,
                    (SELECT COUNT(*) FROM kartu_stok) AS kartu_stok"
        );

        $terakhir = DB::select(
            "SELECT k.created_at, b.nama, k.jenis_transaksi, k.masuk, k.keluar, k.stock
             FROM kartu_stok k
             JOIN barang b ON b.idbarang = k.idbarang
             ORDER BY k.idkartu_stok DESC
             LIMIT 5"
        );

        return view('dashboard.index', compact('ringkas', 'terakhir'));
    }
}
