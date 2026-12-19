@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>
    <p class="muted">Ringkasan database UTS_PBD_148.</p>

    <div class="kartu-grid">
        <div class="kartu"><span>{{ $ringkas->barang }}</span>Barang</div>
        <div class="kartu"><span>{{ $ringkas->vendor }}</span>Vendor</div>
        <div class="kartu"><span>{{ $ringkas->pengadaan }}</span>Pengadaan</div>
        <div class="kartu"><span>{{ $ringkas->penerimaan }}</span>Penerimaan</div>
        <div class="kartu"><span>{{ $ringkas->penjualan }}</span>Penjualan</div>
        <div class="kartu"><span>{{ $ringkas->retur }}</span>Retur</div>
        <div class="kartu"><span>{{ $ringkas->kartu_stok }}</span>Catatan Kartu Stok</div>
    </div>

    <h2>5 Pergerakan Stok Terakhir</h2>
    <div class="tabel-wrap">
    <table>
        <tr><th>Waktu</th><th>Barang</th><th>Jenis</th><th class="r">Masuk</th><th class="r">Keluar</th><th class="r">Stok</th></tr>
        @forelse ($terakhir as $k)
        <tr>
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
        </tr>
        @empty
        <tr><td colspan="6" class="kosong">Belum ada data.</td></tr>
        @endforelse
    </table>
    </div>
@endsection
