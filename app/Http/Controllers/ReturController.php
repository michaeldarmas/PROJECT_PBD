<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class ReturController extends Controller
{
    public function index()
    {
        // Penerimaan yang masih memiliki item bisa diretur (sisa retur > 0 & stok barang > 0)
        $daftarPenerimaan = DB::select("
            SELECT DISTINCT pn.idpenerimaan,
                            pn.created_at,
                            pn.idpengadaan,
                            v.nama_vendor
            FROM penerimaan pn
            JOIN detail_penerimaan dp ON pn.idpenerimaan = dp.idpenerimaan
            LEFT JOIN pengadaan pg ON pn.idpengadaan = pg.idpengadaan
            LEFT JOIN vendor v ON pg.vendor_idvendor = v.idvendor
            LEFT JOIN (
                SELECT iddetail_penerimaan, SUM(jumlah) AS total_retur
                FROM detail_retur
                GROUP BY iddetail_penerimaan
            ) r ON r.iddetail_penerimaan = dp.iddetail_penerimaan
            WHERE (dp.jumlah_terima - COALESCE(r.total_retur, 0)) > 0
              AND hitung_stok(dp.barang_idbarang) > 0
            ORDER BY pn.idpenerimaan DESC
        ");

        // Detail item penerimaan yang masih tersedia untuk diretur
        $detailPenerimaan = DB::select("
            SELECT dp.iddetail_penerimaan,
                   dp.idpenerimaan,
                   dp.barang_idbarang,
                   b.nama AS nama_barang,
                   s.nama_satuan,
                   dp.jumlah_terima,
                   COALESCE(r.total_retur, 0) AS sudah_retur,
                   (dp.jumlah_terima - COALESCE(r.total_retur, 0)) AS sisa_retur,
                   hitung_stok(dp.barang_idbarang) AS stok_tersedia
            FROM detail_penerimaan dp
            JOIN barang b ON dp.barang_idbarang = b.idbarang
            LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
            LEFT JOIN (
                SELECT iddetail_penerimaan, SUM(jumlah) AS total_retur
                FROM detail_retur
                GROUP BY iddetail_penerimaan
            ) r ON r.iddetail_penerimaan = dp.iddetail_penerimaan
            HAVING sisa_retur > 0 AND stok_tersedia > 0
            ORDER BY dp.idpenerimaan DESC, dp.iddetail_penerimaan ASC
        ");

        $riwayatRetur = DB::select("
            SELECT rt.idretur,
                   rt.created_at,
                   rt.idpenerimaan,
                   u.username,
                   dr.iddetail_retur,
                   dr.jumlah,
                   dr.alasan,
                   dp.barang_idbarang,
                   b.nama AS nama_barang,
                   s.nama_satuan
            FROM retur rt
            LEFT JOIN user u ON rt.iduser = u.iduser
            LEFT JOIN detail_retur dr ON rt.idretur = dr.idretur
            LEFT JOIN detail_penerimaan dp ON dr.iddetail_penerimaan = dp.iddetail_penerimaan
            LEFT JOIN barang b ON dp.barang_idbarang = b.idbarang
            LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
            ORDER BY rt.idretur DESC, dr.iddetail_retur DESC
        ");

        return view('retur.index', compact(
            'daftarPenerimaan',
            'detailPenerimaan',
            'riwayatRetur'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idpenerimaan'        => 'required|integer',
            'iddetail_penerimaan' => 'required|integer',
            'jumlah'              => 'required|integer|min:1',
            'alasan'              => 'required|string|max:200',
        ]);

        $iduser = (int) data_get(session('auth_user'), 'iduser');
        if (!$iduser) {
            return redirect('/login')->with('error', 'Sesi login berakhir, silakan login kembali.');
        }

        $idPenerimaan       = (int) $request->idpenerimaan;
        $idDetailPenerimaan = (int) $request->iddetail_penerimaan;
        $jumlah             = (int) $request->jumlah;
        $alasan             = trim($request->alasan);

        try {
            DB::beginTransaction();

            $rowRet = DB::selectOne("SELECT COALESCE(MAX(idretur), 505000) + 1 AS next_id FROM retur FOR UPDATE");
            $idReturBaru = (int) $rowRet->next_id;

            $rowDet = DB::selectOne("SELECT COALESCE(MAX(iddetail_retur), 606000) + 1 AS next_id FROM detail_retur FOR UPDATE");
            $idDetailReturBaru = (int) $rowDet->next_id;

            DB::insert("
                INSERT INTO retur (idretur, created_at, idpenerimaan, iduser)
                VALUES (?, NOW(), ?, ?)
            ", [$idReturBaru, $idPenerimaan, $iduser]);

            // Trigger trg_retur_validasi & trg_retur_kurangi_stok otomatis memvalidasi dan mengurangi kartu_stok
            DB::insert("
                INSERT INTO detail_retur (iddetail_retur, jumlah, alasan, idretur, iddetail_penerimaan)
                VALUES (?, ?, ?, ?, ?)
            ", [$idDetailReturBaru, $jumlah, $alasan, $idReturBaru, $idDetailPenerimaan]);

            DB::commit();

            return redirect('/retur')->with(
                'success',
                "Retur #{$idReturBaru} berhasil dicatat. Stok otomatis dikurangi di kartu stok."
            );
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $this->pesanError($e));
        }
    }
}
