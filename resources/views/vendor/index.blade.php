@extends('layouts.app')
@section('title', 'Vendor')

@section('content')
    <h1>Vendor</h1>
    <p class="muted">Tambah vendor memanggil stored procedure <code>tambahVendor</code>. Daftar dari view <code>v_vendor</code>.</p>

    <form method="POST"
          action="{{ $edit ? route('vendor.update', $edit->idvendor) : route('vendor.store') }}"
          class="baris-form">
        @csrf
        @if ($edit)
            @method('PUT')
            <label><strong>Edit Vendor #{{ $edit->idvendor }}</strong></label>
        @else
            <input type="number" name="idvendor" placeholder="ID Vendor" value="{{ old('idvendor', $nextId) }}" required>
        @endif

        <input type="text" name="nama_vendor" maxlength="100" placeholder="Nama Vendor"
               value="{{ old('nama_vendor', $edit->nama_vendor ?? '') }}" required>

        <select name="badan_hukum">
            <option value="P" @selected(old('badan_hukum', $edit->badan_hukum ?? 'P') === 'P')>PT</option>
            <option value="C" @selected(old('badan_hukum', $edit->badan_hukum ?? 'P') === 'C')>CV</option>
        </select>

        <select name="status">
            <option value="1" @selected((string) old('status', $edit->status ?? '1') === '1')>Aktif</option>
            <option value="0" @selected((string) old('status', $edit->status ?? '1') === '0')>Nonaktif</option>
        </select>

        <button type="submit">{{ $edit ? 'Simpan Perubahan' : 'Tambah Vendor' }}</button>
        @if ($edit)
            <a href="{{ route('vendor.index') }}" class="btn-batal">Batal</a>
        @endif
    </form>

    <div class="tabel-wrap">
    <table>
        <tr><th>NO</th><th>Nama Vendor</th><th>Badan Hukum</th><th>Status</th><th>Aksi</th></tr>
        @forelse ($vendor as $v)
        <tr>
            <td>{{ $v->no }}</td>
            <td>{{ $v->nama }}</td>
            <td>{{ $v->badan_hukum }}</td>
            <td><span class="badge {{ $v->status === 'Aktif' ? 'hijau' : 'abu' }}">{{ $v->status }}</span></td>
            <td>
                <div class="aksi">
                    <a href="{{ route('vendor.index', ['edit' => $v->no]) }}" class="btn-sm btn-edit">Edit</a>
                    <form method="POST" action="{{ route('vendor.destroy', $v->no) }}"
                          onsubmit="return confirm('Hapus vendor {{ $v->nama }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-sm btn-hapus">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="kosong">Belum ada vendor.</td></tr>
        @endforelse
    </table>
    </div>
@endsection
