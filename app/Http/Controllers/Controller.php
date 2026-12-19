<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function pesanError(QueryException $e): string
    {
        $state = (string) ($e->errorInfo[0] ?? '');
        $kode  = (int) ($e->errorInfo[1] ?? 0);
        $pesan = (string) ($e->errorInfo[2] ?? $e->getMessage());

        if ($state === '45000') {
            return $pesan;
        }

        return match ($kode) {
            1062    => 'ID tersebut sudah dipakai, gunakan ID lain.',
            1451    => 'Data tidak dapat dihapus karena masih digunakan pada transaksi atau tabel lain.',
            1452    => 'Data referensi (role / satuan / user / vendor / barang) tidak ditemukan.',
            1305    => 'Objek database belum ada: ' . $pesan,
            default => 'Gagal: ' . $pesan,
        };
    }
}
