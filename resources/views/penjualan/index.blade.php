@extends('layouts.app')

@php
    use App\Support\HakAkses;
    $authUser  = session('auth_user');
    $loginNama = data_get($authUser, 'username', '-');
    $loginRole = data_get($authUser, 'nama_role') ?? data_get($authUser, 'role', '-');
@endphp

@section('content')
<div class="container">
    <h2>Transaksi Penjualan</h2>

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

    @if (HakAkses::bisaKelola('penjualan'))
        <div class="card" style="margin-bottom: 20px;">
            <h3>
                Catat Penjualan
                @if ($marginAktif)
                    <small style="font-weight: normal; color: #555;">(Margin Aktif: {{ $marginAktif->persen }}% + PPN 11%)</small>
                @endif
            </h3>

            @if (count($daftarBarang) === 0)
                <p style="color: #666; margin: 0;">
                    Belum ada barang yang tersedia untuk dijual (stok kosong atau barang nonaktif). Lakukan penerimaan barang terlebih dahulu.
                </p>
            @else
                <form method="POST" action="{{ url('/penjualan') }}">
                    @csrf

                    <div class="form-group">
                        <label for="pilih_barang_penjualan">Barang Tersedia (Aktif &amp; Stok &gt; 0)</label>
                        <select name="idbarang" id="pilih_barang_penjualan" required>
                            <option value="">-- Pilih Barang Tersedia --</option>
                            @foreach ($daftarBarang as $brg)
                                <option
                                    value="{{ $brg->idbarang }}"
                                    data-stok="{{ $brg->stok_tersedia }}"
                                    data-harga="{{ $brg->harga_jual }}"
                                    {{ old('idbarang') == $brg->idbarang ? 'selected' : '' }}
                                >
                                    {{ $brg->idbarang }} - {{ $brg->nama }} (Stok: {{ $brg->stok_tersedia }} {{ $brg->nama_satuan }} | Harga Jual: Rp {{ number_format($brg->harga_jual, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jumlah_jual">Jumlah Jual <span id="info_stok" style="color: #666; font-weight: normal;"></span></label>
                        <input type="number" name="jumlah" id="jumlah_jual" min="1" value="{{ old('jumlah', 1) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Estimasi Pembayaran</label>
                        <div id="estimasi_total" style="padding: 8px 12px; background: #f8f9fa; border: 1px solid #ddd; border-radius: 4px;">
                            Pilih barang dan jumlah untuk melihat rincian harga jual + PPN 11%.
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Kasir / Petugas (Otomatis dari Akun Login)</label>
                        <input type="text" value="{{ $loginNama }} ({{ $loginRole }})" readonly style="background: #f1f3f5; cursor: not-allowed;">
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Penjualan</button>
                </form>
            @endif
        </div>
    @endif

    <div class="card">
        <h3>Riwayat Penjualan</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID Penjualan</th>
                        <th>Tanggal</th>
                        <th>Barang</th>
                        <th>Qty</th>
                        <th>Harga Jual</th>
                        <th>Subtotal</th>
                        <th>PPN (11%)</th>
                        <th>Total</th>
                        <th>Kasir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatPenjualan as $row)
                        <tr>
                            <td>#{{ $row->idpenjualan }}</td>
                            <td>{{ $row->created_at }}</td>
                            <td>{{ $row->idbarang }} - {{ $row->nama_barang }}</td>
                            <td>{{ $row->jumlah }} {{ $row->nama_satuan }}</td>
                            <td>Rp {{ number_format($row->harga_satuan ?? 0, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($row->subtotal_nilai ?? 0, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($row->ppn ?? 0, 0, ',', '.') }}</td>
                            <td><strong>Rp {{ number_format($row->total_nilai ?? 0, 0, ',', '.') }}</strong></td>
                            <td>{{ $row->username ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center;">
                                Belum ada data penjualan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectBarang  = document.getElementById('pilih_barang_penjualan');
    const inputJumlah   = document.getElementById('jumlah_jual');
    const infoStok      = document.getElementById('info_stok');
    const estimasiTotal = document.getElementById('estimasi_total');

    if (!selectBarang || !inputJumlah) return;

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function hitungEstimasi() {
        const selected = selectBarang.options[selectBarang.selectedIndex];
        if (!selected || !selected.value) {
            infoStok.textContent = '';
            inputJumlah.removeAttribute('max');
            estimasiTotal.textContent = 'Pilih barang dan jumlah untuk melihat rincian harga jual + PPN 11%.';
            return;
        }

        const stok  = parseInt(selected.dataset.stok || '0', 10);
        const harga = parseInt(selected.dataset.harga || '0', 10);
        const qty   = parseInt(inputJumlah.value || '0', 10);

        infoStok.textContent = `(Maksimal: ${stok})`;
        inputJumlah.max = stok;

        if (qty > 0) {
            const subtotal = harga * qty;
            const ppn      = Math.round(subtotal * 0.11);
            const total    = subtotal + ppn;
            estimasiTotal.innerHTML =
                `Subtotal: <strong>${formatRupiah(subtotal)}</strong> | ` +
                `PPN 11%: <strong>${formatRupiah(ppn)}</strong> | ` +
                `Total Bayar: <strong>${formatRupiah(total)}</strong>`;
        }
    }

    selectBarang.addEventListener('change', hitungEstimasi);
    inputJumlah.addEventListener('input', hitungEstimasi);
    hitungEstimasi();
});
</script>
@endsection
