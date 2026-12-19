@extends('layouts.app')
@section('title', 'Master Margin Penjualan')

@section('content')
    <h1>Master Margin Penjualan</h1>
    <p class="muted">Menampilkan data dari view <code>v_margin_penjualan</code> serta operasi CRUD raw SQL ke tabel <code>margin_penjualan</code>.</p>

    <form method="POST"
          action="{{ $edit ? route('master.margin.update', $edit->idmargin_penjualan) : route('master.margin.store') }}"
          class="baris-form">
        @csrf
        @if ($edit)
            @method('PUT')
            <label><strong>Edit Margin #{{ $edit->idmargin_penjualan }}</strong></label>
        @else
            <input type="number" name="idmargin_penjualan" placeholder="ID Margin"
                   value="{{ old('idmargin_penjualan', $nextId) }}" required>
        @endif

        <input type="number" step="0.01" min="0" name="persen" placeholder="Persen (%)"
               value="{{ old('persen', $edit->persen ?? '') }}" required>

        <select name="status">
            <option value="1" @selected((string) old('status', $edit->status ?? '1') === '1')>Aktif</option>
            <option value="0" @selected((string) old('status', $edit->status ?? '1') === '0')>Nonaktif</option>
        </select>

        <select name="iduser" required>
            <option value="">-- User Pembuat --</option>
            @foreach ($daftarUser as $u)
                <option value="{{ $u->iduser }}"
                    @selected((string) old('iduser', $edit->iduser ?? '') === (string) $u->iduser)>
                    {{ $u->username }}
                </option>
            @endforeach
        </select>

        <button type="submit">{{ $edit ? 'Simpan Perubahan' : 'Tambah Margin' }}</button>
        @if ($edit)
            <a href="{{ route('master.margin') }}" class="btn-batal">Batal</a>
        @endif
    </form>

    <div class="tabel-wrap">
    <table>
        <tr>
            <th>No</th><th class="r">Persen (%)</th><th>Status</th>
            <th>Dibuat Oleh</th><th>Dibuat</th><th>Diubah</th><th>Aksi</th>
        </tr>
        @forelse ($baris as $b)
        <tr>
            <td>{{ $b->no }}</td>
            <td class="r">{{ $b->persen }}%</td>
            <td><span class="badge {{ $b->status === 'Aktif' ? 'hijau' : 'abu' }}">{{ $b->status }}</span></td>
            <td>{{ $b->dibuat_oleh ?? '-' }}</td>
            <td>{{ $b->dibuat ?? '-' }}</td>
            <td>{{ $b->diubah ?? '-' }}</td>
            <td>
                <div class="aksi">
                    <a href="{{ route('master.margin', ['edit' => $b->no]) }}" class="btn-sm btn-edit">Edit</a>
                    <form method="POST" action="{{ route('master.margin.destroy', $b->no) }}"
                          onsubmit="return confirm('Hapus margin #{{ $b->no }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-sm btn-hapus">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="kosong">Belum ada data margin penjualan.</td></tr>
        @endforelse
    </table>
    </div>
@endsection
