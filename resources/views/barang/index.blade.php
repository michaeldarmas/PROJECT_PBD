@extends('layouts.app')
@section('title', 'Barang')

@section('content')
    <h1>Data Barang &amp; Stok</h1>
    <p class="muted">
        Data dari view <code>v_barang</code>. Stok dihitung function <code>hitung_stok()</code>,
        harga jual dihitung function <code>hitung_harga_jual()</code>.
    </p>

    <form method="POST"
          action="{{ $edit ? route('barang.update', $edit->idbarang) : route('barang.store') }}"
          class="baris-form">
        @csrf
        @if ($edit)
            @method('PUT')
            <label><strong>Edit Barang #{{ $edit->idbarang }}</strong></label>
        @else
            <input type="number" name="idbarang" placeholder="ID Barang" value="{{ old('idbarang', $nextId) }}" required>
        @endif

        <select name="jenis" required>
            <option value="M" @selected(old('jenis', $edit->jenis ?? 'M') === 'M')>M - Material</option>
            <option value="E" @selected(old('jenis', $edit->jenis ?? 'E') === 'E')>E - Elektronik</option>
            <option value="A" @selected(old('jenis', $edit->jenis ?? 'E') === 'A')>A - ATK</option>
            <option value="B" @selected(old('jenis', $edit->jenis ?? 'E') === 'B')>B - Bahan Pokok</option>
            <option value="L" @selected(old('jenis', $edit->jenis ?? 'E') === 'L')>L - Lainnya</option>
        </select>

        <input type="text" name="nama" maxlength="45" placeholder="Nama Barang"
               value="{{ old('nama', $edit->nama ?? '') }}" required>

        <select name="idsatuan" required>
            <option value="">-- Satuan --</option>
            @foreach ($daftarSatuan as $s)
                <option value="{{ $s->idsatuan }}"
                    @selected((string) old('idsatuan', $edit->idsatuan ?? '') === (string) $s->idsatuan)>
                    {{ $s->nama_satuan }}
                </option>
            @endforeach
        </select>

        <input type="number" name="harga" min="0" placeholder="Harga Dasar"
               value="{{ old('harga', $edit->harga ?? '') }}" required>

        <select name="status">
            <option value="1" @selected((string) old('status', $edit->status ?? '1') === '1')>Aktif</option>
            <option value="0" @selected((string) old('status', $edit->status ?? '1') === '0')>Nonaktif</option>
        </select>

        <button type="submit">{{ $edit ? 'Simpan Perubahan' : 'Tambah Barang' }}</button>
        @if ($edit)
            <a href="{{ route('barang.index') }}" class="btn-batal">Batal</a>
        @endif
    </form>

    <div class="tabel-wrap">
    <table>
        <tr>
            <th>ID</th><th>Jenis</th><th>Nama</th><th>Satuan</th>
            <th class="r">Harga</th><th class="r">Harga Jual</th><th>Status</th><th class="r">Stok</th><th>Aksi</th>
        </tr>
        @forelse ($barang as $b)
        <tr>
            <td>{{ $b->id }}</td>
            <td>{{ $b->jenis }}</td>
            <td>{{ $b->nama }}</td>
            <td>{{ $b->satuan ?? '-' }}</td>
            <td class="r">Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
            <td class="r">Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</td>
            <td><span class="badge {{ $b->status === 'Aktif' ? 'hijau' : 'abu' }}">{{ $b->status }}</span></td>
            <td class="r"><strong>{{ $b->stok }}</strong></td>
            <td>
                <div class="aksi">
                    <a href="{{ route('barang.index', ['edit' => $b->id]) }}" class="btn-sm btn-edit">Edit</a>
                    <form method="POST" action="{{ route('barang.destroy', $b->id) }}"
                          onsubmit="return confirm('Hapus barang {{ $b->nama }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-sm btn-hapus">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="9" class="kosong">Belum ada barang.</td></tr>
        @endforelse
    </table>
    </div>
@endsection
