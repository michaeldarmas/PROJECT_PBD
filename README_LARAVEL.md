# UTS PBD — Laravel tanpa Query Builder / Eloquent

Semua akses database memakai **PDO murni** lewat `app/Database/Koneksi.php`.
Tidak ada `DB::table()`, `DB::select()`, Model, maupun Eloquent.
Fitur Laravel yang tetap dipakai: routing, controller, Blade, validasi, CSRF, flash message.

## Cara pasang (di atas proyek `project_pbd` kamu)
1. Ekstrak zip ini ke folder yang berisi `project_pbd/`, pilih **Replace / Timpa** untuk file yang sama.
2. Impor `database.sql` (SQLyog / phpMyAdmin). Catatan: file ini menjalankan DROP DATABASE UTS_PBD_148
   lalu membuatnya ulang, jadi cadangkan dulu kalau ada data penting.
3. Pastikan `.env` berisi:
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=UTS_PBD_148
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=file
   CACHE_DRIVER=file
4. Di terminal VS Code (folder project_pbd):
   php artisan config:clear
   php artisan view:clear
   php artisan serve
5. Buka http://127.0.0.1:8000

Jangan jalankan `php artisan migrate` (tidak diperlukan, tabel dibuat oleh database.sql).

## File
| File | Fungsi |
|---|---|
| app/Database/Koneksi.php | Wrapper PDO: ambil(), satu(), jalankan(), pdo() |
| app/Http/Controllers/*.php | Dashboard, Barang, Vendor, Master, KartuStok, Penerimaan |
| routes/web.php | Daftar rute |
| resources/views/** | Tampilan Blade |
| public/css/pbd.css | Gaya tampilan |
| database.sql | Tabel, view, function, procedure, trigger, data contoh |
