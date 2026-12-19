<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class PenjualanController extends Controller
{
    public function index()
    {
        // Hanya tampilkan barang aktif yang stoknya tersedia (> 0)
        $daftarBarang = DB::select("
            SELECT b.idbarang,
                   b.nama,
                   b.harga AS harga_beli,
                   s.nama_satuan,
                   hitung_stok(b.idbarang) AS stok_tersedia,
                   hitung_harga_jual(b.idbarang) AS harga_jual
            FROM barang b
            LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE b.status = 1
              AND hitung_stok(b.idbarang) > 0
            ORDER BY b.nama ASC
        ");

        $marginAktif = DB::selectOne("
            SELECT idmargin_penjualan, persen
            FROM margin_penjualan
            WHERE status = 1
            ORDER BY created_at DESC, idmargin_penjualan DESC
            LIMIT 1
        ");

        $riwayatPenjualan = DB::select("
            SELECT pj.idpenjualan,
                   pj.created_at,
                   pj.subtotal_nilai,
                   pj.ppn,
                   pj.total_nilai,
                   u.username,
                   m.persen AS margin_persen,
                   dp.idbarang,
                   b.nama AS nama_barang,
                   s.nama_satuan,
                   dp.jumlah,
                   dp.harga_satuan
            FROM penjualan pj
            LEFT JOIN user u ON pj.iduser = u.iduser
            LEFT JOIN margin_penjualan m ON pj.idmargin_penjualan = m.idmargin_penjualan
            LEFT JOIN detail_penjualan dp ON pj.idpenjualan = dp.penjualan_idpenjualan
            LEFT JOIN barang b ON dp.idbarang = b.idbarang
            LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
            ORDER BY pj.idpenjualan DESC, dp.iddetail_penjualan DESC
        ");

        return view('penjualan.index', compact(
            'daftarBarang',
            'marginAktif',
            'riwayatPenjualan'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idbarang' => 'required|integer',
            'jumlah'   => 'required|integer|min:1',
        ]);

        $iduser = (int) data_get(session('auth_user'), 'iduser');
        if (!$iduser) {
            return redirect('/login')->with('error', 'Sesi login berakhir, silakan login kembali.');
        }

        $idbarang = (int) $request->idbarang;
        $jumlah   = (int) $request->jumlah;

        try {
            // SP sp_tambah_penjualan sudah memiliki START TRANSACTION & COMMIT sendiri
            $hasil = DB::select('CALL sp_tambah_penjualan(?, ?, ?)', [$iduser, $idbarang, $jumlah]);
            $idPenjualan = $hasil[0]->idpenjualan ?? '';

            return redirect('/penjualan')->with(
                'success',
                "Penjualan #{$idPenjualan} berhasil dicatat. Stok otomatis berkurang di kartu stok."
            );
        } catch (Throwable $e) {
            return back()->withInput()->with('error', $this->pesanError($e));
        }
    }
}
