<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class PengadaanController extends Controller
{
    public function index()
    {
        // Hanya vendor yang berstatus aktif
        $daftarVendor = DB::select("
            SELECT idvendor, nama_vendor, badan_hukum
            FROM vendor
            WHERE status = '1'
            ORDER BY nama_vendor ASC
        ");

        // Hanya barang yang berstatus aktif
        $daftarBarang = DB::select("
            SELECT b.idbarang, b.nama, b.harga, s.nama_satuan
            FROM barang b
            LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE b.status = 1
            ORDER BY b.nama ASC
        ");

        $riwayatPengadaan = DB::select("
            SELECT pg.idpengadaan,
                   pg.timestamp,
                   pg.status,
                   pg.subtotal_nilai,
                   pg.ppn,
                   pg.total_nilai,
                   v.nama_vendor,
                   u.username,
                   dp.iddetail_pengadaan,
                   dp.idbarang,
                   b.nama AS nama_barang,
                   s.nama_satuan,
                   dp.jumlah,
                   dp.harga_satuan,
                   dp.sub_total
            FROM pengadaan pg
            LEFT JOIN vendor v ON pg.vendor_idvendor = v.idvendor
            LEFT JOIN user u ON pg.user_iduser = u.iduser
            LEFT JOIN detail_pengadaan dp ON pg.idpengadaan = dp.idpengadaan
            LEFT JOIN barang b ON dp.idbarang = b.idbarang
            LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
            ORDER BY pg.idpengadaan DESC, dp.iddetail_pengadaan DESC
        ");

        return view('pengadaan.index', compact(
            'daftarVendor',
            'daftarBarang',
            'riwayatPengadaan'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vendor_idvendor' => 'required|integer',
            'idbarang'        => 'required|integer',
            'jumlah'          => 'required|integer|min:1',
        ]);

        $iduser = (int) data_get(session('auth_user'), 'iduser');
        if (!$iduser) {
            return redirect('/login')->with('error', 'Sesi login berakhir, silakan login kembali.');
        }

        $idvendor = (int)$request->vendor_idvendor;
        $idbarang = (int)$request->idbarang;
        $jumlah   = (int)$request->jumlah;

        try {
            DB::beginTransaction();

            $vendor = DB::selectOne("SELECT idvendor FROM vendor WHERE idvendor = ? AND status = '1'", [$idvendor]);
            if (!$vendor) {
                DB::rollBack();
                return back()->withInput()->with('error', 'Vendor tidak ditemukan atau tidak aktif.');
            }

            $rowPg = DB::selectOne("SELECT COALESCE(MAX(idpengadaan), 202600) + 1 AS next_id FROM pengadaan FOR UPDATE");
            $idPengadaanBaru = (int)$rowPg->next_id;

            DB::insert("
                INSERT INTO pengadaan
                    (idpengadaan, timestamp, user_iduser, status, vendor_idvendor, subtotal_nilai, ppn, total_nilai)
                VALUES
                    (?, NOW(), ?, 'P', ?, 0, 0, 0)
            ", [$idPengadaanBaru, $iduser,$idvendor]);

            // SP otomatis menghitung harga, subtotal, PPN 11%, dan total_nilai
            DB::statement('CALL sp_tambah_detail_pengadaan(?, ?, ?)', [$idPengadaanBaru, $idbarang,$jumlah]);

            DB::commit();

            return redirect('/pengadaan')->with(
                'success',
                "Pengadaan #{$idPengadaanBaru} berhasil dicatat."
            );
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $this->pesanError($e));
        }
    }
}
