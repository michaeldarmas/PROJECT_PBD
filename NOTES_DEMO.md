Bagian Pertama: Function (Dipanggil di dalam query SELECT)

hitung_stok
Fungsi: Menghitung sisa stok terkini barang dari tabel kartu_stok dengan cara menjumlahkan stok masuk dikurangi stok keluar.
Lokasi pemanggilan: PenjualanController, ReturController, serta di dalam stored procedure dan trigger.

hitung_harga_jual
Fungsi: Menghitung harga jual satuan dengan mengambil harga terbaru dari tabel barang lalu menambahkan persentase dari margin_penjualan yang sedang aktif.
Lokasi pemanggilan: PenjualanController dan di dalam sp_tambah_penjualan.




Bagian Kedua: Stored Procedure (Dipanggil manual menggunakan perintah CALL)

sp_tambah_detail_pengadaan
Fungsi: Menambahkan item ke detail_pengadaan sekaligus menghitung ulang subtotal_nilai, ppn 11 persen, dan total_nilai pada tabel pengadaan.
Lokasi pemanggilan: PengadaanController pada method store.

sp_tambah_penjualan
Fungsi: Memvalidasi kecukupan stok dan margin aktif, menghitung harga jual ditambah ppn 11 persen, lalu menyimpan transaksi ke tabel penjualan dan detail_penjualan.
Lokasi pemanggilan: PenjualanController pada method store.

cekStokBarang
Fungsi: Mengecek dan menampilkan sisa stok barang tertentu menggunakan function hitung_stok.
Lokasi: Tersimpan di file database.sql.

tambahVendor
Fungsi: Menambahkan data pemasok baru ke dalam tabel master vendor.
Lokasi: Tersimpan di file database.sql.




Bagian Ketiga: Trigger (Berjalan otomatis di MySQL saat ada perintah INSERT, tidak dipanggil manual di PHP)

after_detailpenerimaan_insert
Fungsi: Berjalan otomatis setelah insert pada detail_penerimaan untuk mencatat stok masuk jenis M ke kartu_stok dan memperbarui harga terbaru pada tabel master barang.
Pemicu di Laravel: PenerimaanController pada method store saat menyimpan detail penerimaan.

trg_penjualan_validasi_stok
Fungsi: Berjalan otomatis sebelum insert pada detail_penjualan untuk menolak transaksi apabila jumlah jual nol atau kurang, atau melebihi sisa stok yang tersedia.
Pemicu di Laravel: PenjualanController pada method store melalui pemanggilan sp_tambah_penjualan.

after_detailpenjualan_insert
Fungsi: Berjalan otomatis setelah insert pada detail_penjualan untuk mencatat stok keluar jenis K ke kartu_stok.
Pemicu di Laravel: PenjualanController pada method store melalui pemanggilan sp_tambah_penjualan.

trg_retur_validasi
Fungsi: Berjalan otomatis sebelum insert pada detail_retur untuk menolak retur apabila barang sudah terjual sejak diterima, nomor penerimaan tidak cocok, jumlah retur melebihi jumlah terima, atau stok tidak mencukupi.
Pemicu di Laravel: ReturController pada method store saat menyimpan detail retur.

trg_retur_kurangi_stok
Fungsi: Berjalan otomatis setelah insert pada detail_retur untuk mencatat stok keluar jenis R ke kartu_stok.
Pemicu di Laravel: ReturController pada method store saat menyimpan detail retur.
