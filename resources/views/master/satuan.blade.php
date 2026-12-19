@extends('layouts.app')
@section('title', 'Master Satuan')

@section('content')
    <h1>Master Satuan</h1>
    <p class="muted">Menampilkan data dari view <code>v_satuan</code> serta operasi CRUD raw SQL ke tabel <code>satuan</code>.</p>

    <form method="POST"
          action="{{ $edit ? route('master.satuan.update', $edit->idsatuan) : route('master.satuan.store') }}"
          class="baris-form">
        @csrf
        @if ($edit)
            @method('PUT')
            <label><strong>Edit Satuan #{{ $edit->idsatuan }}</strong></label>
        @else
            <input type="number" name="idsatuan" placeholder="ID Satuan" value="{{ old('idsatuan', $nextId) }}" required>
        @endif

        <input type="text" name="nama_satuan" maxlength="45" placeholder="Nama Satuan (mis. Pcs, Box)"
               value="{{ old('nama_satuan', $edit->nama_satuan ?? '') }}" required>

        <select name="status">
            <option value="1" @selected((string) old('status', $edit->status ?? '1') === '1')>Aktif</option>
            <option value="0" @selected((string) old('status', $edit->status ?? '1') === '0')>Nonaktif</option>
        </select>

        <button type="submit">{{ $edit ? 'Simpan Perubahan' : 'Tambah Satuan' }}</button>
        @if ($edit)
            <a href="{{ route('master.satuan') }}" class="btn-batal">Batal</a>
        @endif
    </form>

    <div class="tabel-wrap">
    <table>
        <tr><th>No</th><th>Nama Satuan</th><th>Status</th><th>Aksi</th></tr>
        @forelse ($baris as $b)
        <tr>
            <td>{{ $b->no }}</td>
            <td>{{ $b->nama }}</td>
            <td><span class="badge {{ $b->status === 'Aktif' ? 'hijau' : 'abu' }}">{{ $b->status }}</span></td>
            <td>
                <div class="aksi">
                    <a href="{{ route('master.satuan', ['edit' => $b->no]) }}" class="btn-sm btn-edit">Edit</a>
                    <form method="POST" action="{{ route('master.satuan.destroy', $b->no) }}"
                          onsubmit="return confirm('Hapus satuan {{ $b->nama }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-sm btn-hapus">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="4" class="kosong">Belum ada data satuan.</td></tr>
        @endforelse
    </table>
    </div>
@endsection
