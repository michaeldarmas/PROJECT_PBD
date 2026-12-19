@extends('layouts.app')

@php
    use App\Support\HakAkses;
    $authUser  = session('auth_user');
    $loginNama = data_get($authUser, 'username', '-');
    $loginRole = data_get($authUser, 'nama_role') ?? data_get($authUser, 'role', '-');
@endphp

@section('content')
<div class="container">
    <h2>Transaksi Retur Barang</h2>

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

    @if (HakAkses::bisaKelola('retur'))
        <div class="card" style="margin-bottom: 20px;">
            <h3>Catat Retur</h3>

            @if (count($daftarPenerimaan) === 0)
                <p style="color: #666; margin: 0;">
                    Belum ada transaksi penerimaan yang tersedia untuk diretur.
                </p>
            @else
                <form method="POST" action="{{ url('/retur') }}">
                    @csrf

                    <div class="form-group">
                        <label for="pilih_penerimaan_retur">No. Penerimaan</label>
                        <select name="idpenerimaan" id="pilih_penerimaan_retur" required>
                            <option value="">-- Pilih No. Penerimaan --</option>
                            @foreach ($daftarPenerimaan as $pn)
                                <option value="{{ $pn->idpenerimaan }}" {{ old('idpenerimaan') == $pn->idpenerimaan ? 'selected' : '' }}>
                                    #{{ $pn->idpenerimaan }} (Pengadaan #{{ $pn->idpengadaan }} - {{ $pn->nama_vendor ?? 'Vendor' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="pilih_detail_penerimaan">Barang Diterima (Tersedia untuk Diretur)</label>
                        <select name="iddetail_penerimaan" id="pilih_detail_penerimaan" required>
                            <option value="">-- Pilih No. Penerimaan Terlebih Dahulu --</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jumlah_retur">Jumlah Retur <span id="info_maks_retur" style="color: #666; font-weight: normal;"></span></label>
                        <input type="number" name="jumlah" id="jumlah_retur" min="1" value="{{ old('jumlah', 1) }}" required>
                    </div>

                    <div class="form-group">
                        <label for="alasan_retur">Alasan Retur</label>
                        <input type="text" name="alasan" id="alasan_retur" maxlength="200" placeholder="Contoh: Barang rusak / tidak sesuai pesanan" value="{{ old('alasan') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Petugas (Otomatis dari Akun Login)</label>
                        <input type="text" value="{{ $loginNama }} ({{ $loginRole }})" readonly style="background: #f1f3f5; cursor: not-allowed;">
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Retur</button>
                </form>
            @endif
        </div>
    @endif

    <div class="card">
        <h3>Riwayat Retur</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID Retur</th>
                        <th>Tanggal</th>
                        <th>No. Penerimaan</th>
                        <th>Barang</th>
                        <th>Jumlah Retur</th>
                        <th>Alasan</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatRetur as $row)
                        <tr>
                            <td>#{{ $row->idretur }}</td>
                            <td>{{ $row->created_at }}</td>
                            <td>#{{ $row->idpenerimaan }}</td>
                            <td>{{ $row->barang_idbarang }} - {{ $row->nama_barang }}</td>
                            <td>{{ $row->jumlah }} {{ $row->nama_satuan }}</td>
                            <td>{{ $row->alasan }}</td>
                            <td>{{ $row->username ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center;">
                                Belum ada data retur.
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
    const detailPenerimaan = @json($detailPenerimaan);
    const oldDetailId      = @json(old('iddetail_penerimaan'));
    const selectPenerimaan = document.getElementById('pilih_penerimaan_retur');
    const selectDetail     = document.getElementById('pilih_detail_penerimaan');
    const inputJumlah      = document.getElementById('jumlah_retur');
    const infoMaks         = document.getElementById('info_maks_retur');

    if (!selectPenerimaan || !selectDetail) return;

    function isiBarangRetur(idPenerimaan, presetDetailId = null) {
        const items = detailPenerimaan.filter(item => String(item.idpenerimaan) === String(idPenerimaan));

        selectDetail.innerHTML = '';
        infoMaks.textContent = '';
        inputJumlah.removeAttribute('max');

        if (!idPenerimaan) {
            selectDetail.innerHTML = '<option value="">-- Pilih No. Penerimaan Terlebih Dahulu --</option>';
            return;
        }

        if (items.length === 0) {
            selectDetail.innerHTML = '<option value="">-- Tidak Ada Barang Tersedia untuk Diretur --</option>';
            return;
        }

        const defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = '-- Pilih Barang --';
        selectDetail.appendChild(defaultOpt);

        items.forEach(item => {
            const maksBisaRetur = Math.min(Number(item.sisa_retur), Number(item.stok_tersedia));
            const opt = document.createElement('option');
            opt.value = item.iddetail_penerimaan;
            opt.textContent = `${item.barang_idbarang} - ${item.nama_barang} (Terima: ${item.jumlah_terima}, Sisa Retur: ${item.sisa_retur}, Stok: ${item.stok_tersedia} ${item.nama_satuan ?? ''})`;
            opt.dataset.maks = maksBisaRetur;

            if (presetDetailId && String(presetDetailId) === String(item.iddetail_penerimaan)) {
                opt.selected = true;
            }
            selectDetail.appendChild(opt);
        });

        if (!presetDetailId && items.length === 1) {
            selectDetail.selectedIndex = 1;
            selectDetail.dispatchEvent(new Event('change'));
        }
    }

    selectPenerimaan.addEventListener('change', function () {
        isiBarangRetur(this.value);
    });

    selectDetail.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        if (!selected || !selected.value) {
            infoMaks.textContent = '';
            inputJumlah.removeAttribute('max');
            return;
        }

        const maks = parseInt(selected.dataset.maks || '0', 10);
        if (maks > 0) {
            inputJumlah.max      = maks;
            infoMaks.textContent = `(Maksimal retur: ${maks})`;
            if (Number(inputJumlah.value) > maks) {
                inputJumlah.value = maks;
            }
        }
    });

    if (selectPenerimaan.value) {
        isiBarangRetur(selectPenerimaan.value, oldDetailId);
    }
});
</script>
@endsection
