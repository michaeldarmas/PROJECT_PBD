@extends('layouts.app')

@php
    use App\Support\HakAkses;
    $authUser  = session('auth_user');
    $loginNama = data_get($authUser, 'username', '-');
    $loginRole = data_get($authUser, 'nama_role') ?? data_get($authUser, 'role', '-');
@endphp

@section('content')
<div class="container">
    <h2>Transaksi Penerimaan Barang</h2>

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

    @if (HakAkses::bisaKelola('penerimaan'))
        <div class="card" style="margin-bottom: 20px;">
            <h3>Catat Penerimaan</h3>

            @if (count($daftarPengadaan) === 0)
                <p style="color: #666; margin: 0;">
                    Semua pengadaan sudah diterima lengkap. Buat pengadaan baru terlebih dahulu untuk mencatat penerimaan.
                </p>
            @else
                <form method="POST" action="{{ url('/penerimaan') }}">
                    @csrf

                    <div class="form-group">
                        <label for="pilih_pengadaan">No. Pengadaan (Masih Ada Sisa Belum Diterima)</label>
                        <select name="idpengadaan" id="pilih_pengadaan" required>
                            <option value="">-- Pilih Pengadaan --</option>
                            @foreach ($daftarPengadaan as $pg)
                                <option value="{{ $pg->idpengadaan }}" {{ old('idpengadaan') == $pg->idpengadaan ? 'selected' : '' }}>
                                    #{{ $pg->idpengadaan }} - {{ $pg->nama_vendor ?? 'Vendor' }} (Total: Rp {{ number_format($pg->total_nilai, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="pilih_barang_penerimaan">Barang Tersedia (Belum Diterima Lengkap)</label>
                        <select name="barang_idbarang" id="pilih_barang_penerimaan" required>
                            <option value="">-- Pilih Pengadaan Terlebih Dahulu --</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jumlah_terima">Jumlah Terima <span id="info_sisa_terima" style="color: #666; font-weight: normal;"></span></label>
                        <input type="number" name="jumlah_terima" id="jumlah_terima" min="1" value="{{ old('jumlah_terima') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="harga_satuan_terima">Harga Satuan Terima (Otomatis Update Harga Master Barang)</label>
                        <input type="number" name="harga_satuan_terima" id="harga_satuan_terima" min="1" value="{{ old('harga_satuan_terima') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Petugas (Otomatis dari Akun Login)</label>
                        <input type="text" value="{{ $loginNama }} ({{ $loginRole }})" readonly style="background: #f1f3f5; cursor: not-allowed;">
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Penerimaan</button>
                </form>
            @endif
        </div>
    @endif

    <div class="card">
        <h3>Riwayat Penerimaan</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID Penerimaan</th>
                        <th>Tanggal</th>
                        <th>No. Pengadaan</th>
                        <th>Vendor</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Harga Terima</th>
                        <th>Subtotal</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatPenerimaan as $row)
                        <tr>
                            <td>#{{ $row->idpenerimaan }}</td>
                            <td>{{ $row->created_at }}</td>
                            <td>#{{ $row->idpengadaan }}</td>
                            <td>{{ $row->nama_vendor ?? '-' }}</td>
                            <td>{{ $row->barang_idbarang }} - {{ $row->nama_barang }}</td>
                            <td>{{ $row->jumlah_terima }} {{ $row->nama_satuan }}</td>
                            <td>Rp {{ number_format($row->harga_satuan_terima ?? 0, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($row->sub_total_terima ?? 0, 0, ',', '.') }}</td>
                            <td>{{ $row->username ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align: center;">
                                Belum ada data penerimaan.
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
    const detailPengadaan = @json($detailPengadaan);
    const oldBarangId     = @json(old('barang_idbarang'));
    const selectPengadaan = document.getElementById('pilih_pengadaan');
    const selectBarang    = document.getElementById('pilih_barang_penerimaan');
    const inputJumlah     = document.getElementById('jumlah_terima');
    const inputHarga      = document.getElementById('harga_satuan_terima');
    const infoSisa        = document.getElementById('info_sisa_terima');

    if (!selectPengadaan || !selectBarang) return;

    function isiBarangTersedia(idPengadaan, presetBarangId = null) {
        const items = detailPengadaan.filter(item => String(item.idpengadaan) === String(idPengadaan));

        selectBarang.innerHTML = '';
        infoSisa.textContent = '';
        inputJumlah.removeAttribute('max');

        if (!idPengadaan) {
            selectBarang.innerHTML = '<option value="">-- Pilih Pengadaan Terlebih Dahulu --</option>';
            return;
        }

        if (items.length === 0) {
            selectBarang.innerHTML = '<option value="">-- Tidak Ada Sisa Barang --</option>';
            return;
        }

        const defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = '-- Pilih Barang Tersedia --';
        selectBarang.appendChild(defaultOpt);

        items.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.idbarang;
            opt.textContent = `${item.idbarang} - ${item.nama_barang} (Pesan: ${item.jumlah_pesan}, Diterima: ${item.sudah_diterima}, Sisa: ${item.sisa_terima} ${item.nama_satuan ?? ''})`;
            opt.dataset.sisa  = item.sisa_terima;
            opt.dataset.harga = item.harga_satuan;

            if (presetBarangId && String(presetBarangId) === String(item.idbarang)) {
                opt.selected = true;
            }
            selectBarang.appendChild(opt);
        });

        if (!presetBarangId && items.length === 1) {
            selectBarang.selectedIndex = 1;
            selectBarang.dispatchEvent(new Event('change'));
        }
    }

    selectPengadaan.addEventListener('change', function () {
        inputJumlah.value = '';
        inputHarga.value  = '';
        isiBarangTersedia(this.value);
    });

    selectBarang.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        if (!selected || !selected.value) {
            infoSisa.textContent = '';
            inputJumlah.removeAttribute('max');
            return;
        }

        if (selected.dataset.sisa) {
            inputJumlah.value    = selected.dataset.sisa;
            inputJumlah.max      = selected.dataset.sisa;
            infoSisa.textContent = `(Maksimal sisa: ${selected.dataset.sisa})`;
        }
        if (selected.dataset.harga) {
            inputHarga.value = selected.dataset.harga;
        }
    });

    if (selectPengadaan.value) {
        isiBarangTersedia(selectPengadaan.value, oldBarangId);
    }
});
</script>
@endsection
