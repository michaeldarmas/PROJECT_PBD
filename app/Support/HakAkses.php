<?php

namespace App\Support;

class HakAkses
{
    /**
     * Daftar izin per idrole:
     * - 'kelola' : boleh melihat + menambah / mengedit / menghapus
     * - 'lihat'  : hanya boleh melihat data (read-only)
     */
    private static array $aturan = [
        // 1. Super Admin: akses penuh ke semua modul
        1 => [
            'kelola' => ['satuan', 'role', 'user', 'margin', 'barang', 'vendor', 'pengadaan', 'penerimaan', 'penjualan', 'retur', 'kartu_stok'],
            'lihat'  => [],
        ],
        // 2. Staff: kelola master barang, satuan, vendor
        2 => [
            'kelola' => ['satuan', 'barang', 'vendor'],
            'lihat'  => ['kartu_stok'],
        ],
        // 3. Kasir: fokus transaksi penjualan
        3 => [
            'kelola' => ['penjualan'],
            'lihat'  => ['barang', 'kartu_stok'],
        ],
        // 4. Gudang: fokus penerimaan barang masuk & retur ke vendor
        4 => [
            'kelola' => ['penerimaan', 'retur'],
            'lihat'  => ['barang', 'pengadaan', 'kartu_stok'],
        ],
        // 5. Manager: kelola pengadaan & margin harga, serta monitoring semua laporan/transaksi
        5 => [
            'kelola' => ['margin', 'pengadaan'],
            'lihat'  => ['barang', 'vendor', 'penerimaan', 'penjualan', 'retur', 'kartu_stok'],
        ],
    ];

    public static function idRole(): int
    {
        return (int) session('auth_user.idrole', 0);
    }

    public static function bisaKelola(string $modul): bool
    {
        $role = self::idRole();
        return in_array($modul, self::$aturan[$role]['kelola'] ?? [], true);
    }

    public static function bisaLihat(string $modul): bool
    {
        $role = self::idRole();
        return self::bisaKelola($modul)
            || in_array($modul, self::$aturan[$role]['lihat'] ?? [], true);
    }
}
