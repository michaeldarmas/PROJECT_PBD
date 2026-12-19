<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class PenerimaanController extends Controller
{
    public function index()
    {
        // Tampilkan pengadaan berstatus 'P' yang masih memiliki sisa barang belum diterima
        $daftarPengadaan = DB::select("
            SELECT p.idpengadaan, p.timestamp, p.total_nilai, v.nama_vendor
            FROM pengadaan p
            LEFT JOIN vendor v ON p.vendor_idvendor = v.idvendor
            WHERE p.status = 'P'
              AND EXISTS (
                  SELECT dp.idbarang
                  FROM detail_pengadaan dp
                  JOIN barang b ON dp.idbarang = b.idbarang
                  LEFT JOIN (
                      SELECT pn.idpengadaan,
                             dtp.barang_idbarang,
                             SUM(dtp.jumlah_terima) AS total_terima
                      FROM detail_penerimaan dtp
                      JOIN penerimaan pn ON dtp.idpenerimaan = pn.idpenerimaan
                      GROUP BY pn.idpengadaan, dtp.barang_idbarang
                  ) terima ON terima.idpengadaan = dp.idpengadaan
                          AND terima.barang_idbarang = dp.idbarang
                  WHERE dp.idpengadaan = p.idpengadaan
                    AND b.status = 1
                  GROUP BY dp.idbarang, terima.total_terima
                  HAVING (SUM(dp.jumlah) - COALESCE(terima.total_terima, 0)) > 0
              )
            ORDER BY p.idpengadaan DESC
        ");

        // Detail barang per pengadaan beserta jumlah pesan, sudah diterima, dan sisa
        $detailPengadaan = DB::select("
            SELECT dp.idpengadaan,
                   dp.idbarang,
                   b.nama AS nama_barang,
                   s.nama_satuan,
                   SUM(dp.jumlah) AS jumlah_pesan,
                   MAX(dp.harga_satuan) AS harga_satuan,
                   COALESCE(terima.total_terima, 0) AS sudah_diterima,
                   (SUM(dp.jumlah) - COALESCE(terima.total_terima, 0)) AS sisa_terima
            FROM detail_pengadaan dp
            JOIN pengadaan p ON dp.idpengadaan = p.idpengadaan
            JOIN barang b ON dp.idbarang = b.idbarang
            LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
            LEFT JOIN (
                SELECT pn.idpengadaan,
                       dtp.barang_idbarang,
                       SUM(dtp.jumlah_terima) AS total_terima
                FROM detail_penerimaan dtp
                JOIN penerimaan pn ON dtp.idpenerimaan = pn.idpenerimaan
                GROUP BY pn.idpengadaan, dtp.barang_idbarang
            ) terima ON terima.idpengadaan = dp.idpengadaan
                    AND terima.barang_idbarang = dp.idbarang
            WHERE p.status = 'P'
              AND b.status = 1
            GROUP BY dp.idpengadaan, dp.idbarang, b.nama, s.nama_satuan, terima.total_terima
            HAVING sisa_terima > 0
            ORDER BY dp.idpengadaan DESC, dp.idbarang ASC
        ");

        $riwayatPenerimaan = DB::select("
            SELECT pn.idpenerimaan,
                   pn.created_at,
                   pn.status,
                   pn.idpengadaan,
                   v.nama_vendor,
                   u.username,
                   dp.iddetail_penerimaan,
                   dp.barang_idbarang,
                   b.nama AS nama_barang,
                   s.nama_satuan,
                   dp.jumlah_terima,
                   dp.harga_satuan_terima,
                   dp.sub_total_terima
            FROM penerimaan pn
            LEFT JOIN pengadaan pg ON pn.idpengadaan = pg.idpengadaan
            LEFT JOIN vendor v ON pg.vendor_idvendor = v.idvendor
            LEFT JOIN user u ON pn.iduser = u.iduser
            LEFT JOIN detail_penerimaan dp ON pn.idpenerimaan = dp.idpenerimaan
            LEFT JOIN barang b ON dp.barang_idbarang = b.idbarang
            LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
            ORDER BY pn.idpenerimaan DESC, dp.iddetail_penerimaan DESC
        ");

        return view('penerimaan.index', compact(
            'daftarPengadaan',
            'detailPengadaan',
            'riwayatPenerimaan'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idpengadaan'         => 'required|integer',
            'barang_idbarang'     => 'required|integer',
            'jumlah_terima'       => 'required|integer|min:1',
            'harga_satuan_terima' => 'required|integer|min:1',
        ]);

        $iduser = (int) data_get(session('auth_user'), 'iduser');
        if (!$iduser) {
            return redirect('/login')->with('error', 'Sesi login berakhir, silakan login kembali.');
        }

        $idpengadaan  = (int) $request->idpengadaan;
        $idbarang     = (int) $request->barang_idbarang;
        $jumlahTerima = (int) $request->jumlah_terima;
        $hargaTerima  = (int) $request->harga_satuan_terima;

        try {
            DB::beginTransaction();

            $pengadaan = DB::selectOne("
                SELECT idpengadaan
                FROM pengadaan
                WHERE idpengadaan = ? AND status = 'P'
                FOR UPDATE
            ", [$idpengadaan]);

            if (!$pengadaan) {
                DB::rollBack();
                return back()->withInput()->with('error', 'Pengadaan tidak ditemukan atau sudah selesai diterima.');
            }

            $cekSisa = DB::selectOne("
                SELECT SUM(dp.jumlah) AS jumlah_pesan,
                       COALESCE(terima.total_terima, 0) AS sudah_diterima,
                       (SUM(dp.jumlah) - COALESCE(terima.total_terima, 0)) AS sisa_terima
                FROM detail_pengadaan dp
                JOIN barang b ON dp.idbarang = b.idbarang
                LEFT JOIN (
                    SELECT pn.idpengadaan,
                           dtp.barang_idbarang,
                           SUM(dtp.jumlah_terima) AS total_terima
                    FROM detail_penerimaan dtp
                    JOIN penerimaan pn ON dtp.idpenerimaan = pn.idpenerimaan
                    WHERE pn.idpengadaan = ? AND dtp.barang_idbarang = ?
                    GROUP BY pn.idpengadaan, dtp.barang_idbarang
                ) terima ON terima.idpengadaan = dp.idpengadaan
                        AND terima.barang_idbarang = dp.idbarang
                WHERE dp.idpengadaan = ?
                  AND dp.idbarang = ?
                  AND b.status = 1
                GROUP BY dp.idbarang, terima.total_terima
            ", [$idpengadaan, $idbarang, $idpengadaan, $idbarang]);

            if (!$cekSisa) {
                DB::rollBack();
                return back()->withInput()->with('error', 'Barang tidak tersedia pada pengadaan yang dipilih.');
            }

            $sisaTersedia = (int) $cekSisa->sisa_terima;
            if ($sisaTersedia <= 0) {
                DB::rollBack();
                return back()->withInput()->with('error', 'Seluruh pesanan barang ini sudah diterima.');
            }

            if ($jumlahTerima > $sisaTersedia) {
                DB::rollBack();
                return back()->withInput()->with(
                    'error',
                    "Jumlah terima ({$jumlahTerima}) melebihi sisa pesanan yang belum diterima ({$sisaTersedia})."
                );
            }

            $rowPn = DB::selectOne("SELECT COALESCE(MAX(idpenerimaan), 303000) + 1 AS next_id FROM penerimaan FOR UPDATE");
            $idPenerimaanBaru = (int) $rowPn->next_id;

            $rowDp = DB::selectOne("SELECT COALESCE(MAX(iddetail_penerimaan), 404000) + 1 AS next_id FROM detail_penerimaan FOR UPDATE");
            $idDetailBaru = (int) $rowDp->next_id;

            $subTotalTerima = $jumlahTerima * $hargaTerima;

            DB::insert("
                INSERT INTO penerimaan (idpenerimaan, created_at, status, idpengadaan, iduser)
                VALUES (?, NOW(), 'S', ?, ?)
            ", [$idPenerimaanBaru, $idpengadaan, $iduser]);

            // Trigger otomatis menambah kartu_stok & mengupdate harga master barang
            DB::insert("
                INSERT INTO detail_penerimaan
                    (iddetail_penerimaan, idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima)
                VALUES (?, ?, ?, ?, ?, ?)
            ", [$idDetailBaru, $idPenerimaanBaru, $idbarang, $jumlahTerima, $hargaTerima, $subTotalTerima]);

            $sisaItem = DB::selectOne("
                SELECT COUNT(*) AS belum_selesai
                FROM (
                    SELECT dp.idbarang
                    FROM detail_pengadaan dp
                    LEFT JOIN (
                        SELECT pn.idpengadaan,
                               dtp.barang_idbarang,
                               SUM(dtp.jumlah_terima) AS total_terima
                        FROM detail_penerimaan dtp
                        JOIN penerimaan pn ON dtp.idpenerimaan = pn.idpenerimaan
                        WHERE pn.idpengadaan = ?
                        GROUP BY pn.idpengadaan, dtp.barang_idbarang
                    ) terima ON terima.idpengadaan = dp.idpengadaan
                            AND terima.barang_idbarang = dp.idbarang
                    WHERE dp.idpengadaan = ?
                    GROUP BY dp.idbarang, terima.total_terima
                    HAVING (SUM(dp.jumlah) - COALESCE(terima.total_terima, 0)) > 0
                ) t
            ", [$idpengadaan, $idpengadaan]);

            $belumSelesai = (int) ($sisaItem->belum_selesai ?? 0);

            if ($belumSelesai === 0) {
                DB::update("UPDATE pengadaan SET status = 'S' WHERE idpengadaan = ?", [$idpengadaan]);
                $infoStatus = "Seluruh item pengadaan #{$idpengadaan} sudah diterima lengkap.";
            } else {
                $sisaSetelahIni = $sisaTersedia - $jumlahTerima;
                $infoStatus = $sisaSetelahIni > 0
                    ? "Sisa barang ini yang belum diterima: {$sisaSetelahIni}."
                    : "Masih ada item lain pada pengadaan #{$idpengadaan} yang belum diterima.";
            }

            DB::commit();

            return redirect('/penerimaan')->with(
                'success',
                "Penerimaan #{$idPenerimaanBaru} berhasil dicatat. {$infoStatus}"
            );
        } catch (Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', $this->pesanError($e));
        }
    }
}
