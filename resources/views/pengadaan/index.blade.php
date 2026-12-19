@extends('layouts.app')

@php
    use App\Support\HakAkses;
    $authUser  = session('auth_user');
    $loginNama = data_get($authUser, 'username', '-');
    $loginRole = data_get($authUser, 'nama_role') ?? data_get($authUser, 'role', '-');
@endphp

@section('content')
<div class="container">
    <h2>Transaksi Pengadaan Barang</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (HakAkses::bisaKelola('pengadaan'))
        <div class="card" style="margin-bottom: 20px;">
            <h3>Catat Pengadaan</h3>

            <form method="POST" action="{{ url('/pengadaan') }}">
                @csrf

                <div class="form-group">
                    <label for="vendor_idvendor">Vendor</label>
                    <select name="vendor_idvendor" id="vendor_idvendor" required>
                        <option value="">-- Pilih Vendor Aktif --</option>
                        @foreach ($daftarVendor as $v)
                            <option value="{{ $v->idvendor }}" {{ old('vendor_idvendor') == $v->idvendor ? 'selected' : '' }}>
                                {{ $v->idvendor }} - {{ $v->nama_vendor }} ({{ $v->badan_hukum === 'P' ? 'PT' : 'CV' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="pilih_barang_pengadaan">Barang (Aktif)</label>
                    <select name="idbarang" id="pilih_barang_pengadaan" required>
                        <option value="">-- Pilih Barang Aktif --</option>
                        @foreach ($daftarBarang as $brg)
                            <option
                                value="{{ $brg->idbarang }}"
                                data-harga="{{ $brg->harga }}"
                                {{ old('idbarang') == $brg->idbarang ? 'selected' : '' }}
                            >
                                {{ $brg->idbarang }} - {{ $brg->nama }} (Harga Master: Rp {{ number_format($brg->harga, 0, ',', '.') }} / {{ $brg->nama_satuan }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="jumlah_pesan">Jumlah Pesan</label>
                    <input type="number" name="jumlah" id="jumlah_pesan" min="1" value="{{ old('jumlah', 1) }}" required>
                </div>

                <div class="form-group">
                    <label>Petugas (Otomatis dari Akun Login)</label>
                    <input type="text" value="{{ $loginNama }} ({{ $loginRole }})" readonly style="background: #f1f3f5; cursor: not-allowed;">
                </div>

                <button type="submit" class="btn btn-primary">Simpan Pengadaan</button>
            </form>
        </div>
    @endif

    <div class="card">
        <h3>Riwayat Pengadaan</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID Pengadaan</th>
                        <th>Tanggal</th>
                        <th>Vendor</th>
                        <th>Barang</th>
                        <th>Qty</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal</th>
                        <th>PPN (11%)</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatPengadaan as $row)
                        <tr>
                            <td>#{{ $row->idpengadaan }}</td>
                            <td>{{ $row->timestamp }}</td>
                            <td>{{ $row->nama_vendor ?? '-' }}</td>
                            <td>{{ $row->idbarang }} - {{ $row->nama_barang }}</td>
                            <td>{{ $row->jumlah }} {{ $row->nama_satuan }}</td>
                            <td>Rp {{ number_format($row->harga_satuan ?? 0, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($row->subtotal_nilai ?? 0, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($row->ppn ?? 0, 0, ',', '.') }}</td>
                            <td><strong>Rp {{ number_format($row->total_nilai ?? 0, 0, ',', '.') }}</strong></td>
                            <td>{{ $row->status === 'S' ? 'Selesai Diterima' : 'Proses' }}</td>
                            <td>{{ $row->username ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" style="text-align: center;">
                                Belum ada data pengadaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
