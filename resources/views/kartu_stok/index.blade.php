@extends('layouts.app')
@section('title', 'Kartu Stok')

@section('content')
    <h1>Kartu Stok</h1>
    <p class="muted">Riwayat barang masuk dan keluar. Semua baris dibuat otomatis oleh trigger (penerimaan, penjualan, retur). Pilih satu barang untuk melihat stok saat ini.</p>

    <form method="GET" action="{{ route('kartu-stok.index') }}" class="baris-form">
        <select name="barang">
            <option value="">Semua barang</option>
            @foreach ($daftarBarang as $b)
                <option value="{{ $b->idbarang }}" @selected((string) $filter === (string) $b->idbarang)>
                    {{ $b->idbarang }} - {{ $b->nama }}
                </option>
            @endforeach
        </select>
        <button type="submit">Filter</button>
    </form>

    @if ($stokSaatIni)
        <div class="alert info">
            Stok saat ini barang #{{ $stokSaatIni->idbarang }}:
            <strong>{{ $stokSaatIni->stok_tersedia }}</strong>
            (hasil stored procedure <code>cekStokBarang</code>).
        </div>
    @endif

    <div class="tabel-wrap">
    <table>
        <tr>
            <th>ID</th><th>Waktu</th><th>Barang</th><th>Jenis</th>
            <th class="r">Masuk</th><th class="r">Keluar</th><th class="r">Stok</th><th>No. Transaksi</th>
        </tr>
        @forelse ($kartu as $k)
        <tr>
            <td>{{ $k->idkartu_stok }}</td>
            <td>{{ $k->created_at }}</td>
            <td>{{ $k->nama }}</td>
            <td>
                @switch($k->jenis_transaksi)
                    @case('M') Masuk (penerimaan) @break
                    @case('K') Keluar (penjualan) @break
                    @case('R') Keluar (retur) @break
                    @default {{ $k->jenis_transaksi }}
                @endswitch
            </td>
            <td class="r">{{ $k->masuk }}</td>
            <td class="r">{{ $k->keluar }}</td>
            <td class="r"><strong>{{ $k->stock }}</strong></td>
            <td>{{ $k->idtransaksi }}</td>
        </tr>
        @empty
        <tr><td colspan="8" class="kosong">Belum ada catatan stok.</td></tr>
        @endforelse
    </table>
    </div>
@endsection
