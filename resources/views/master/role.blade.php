@extends('layouts.app')
@section('title', 'Master Role')

@section('content')
    <h1>Master Role</h1>
    <p class="muted">Menampilkan data dari view <code>v_role</code> serta operasi CRUD raw SQL ke tabel <code>role</code>.</p>

    <form method="POST"
          action="{{ $edit ? route('master.role.update', $edit->idrole) : route('master.role.store') }}"
          class="baris-form">
        @csrf
        @if ($edit)
            @method('PUT')
            <label><strong>Edit Role #{{ $edit->idrole }}</strong></label>
        @else
            <input type="number" name="idrole" placeholder="ID Role" value="{{ old('idrole', $nextId) }}" required>
        @endif

        <input type="text" name="nama_role" maxlength="100" placeholder="Nama Role (mis. Admin, Kasir)"
               value="{{ old('nama_role', $edit->nama_role ?? '') }}" required>

        <button type="submit">{{ $edit ? 'Simpan Perubahan' : 'Tambah Role' }}</button>
        @if ($edit)
            <a href="{{ route('master.role') }}" class="btn-batal">Batal</a>
        @endif
    </form>

    <div class="tabel-wrap">
    <table>
        <tr><th>No</th><th>Nama Role</th><th>Aksi</th></tr>
        @forelse ($baris as $b)
        <tr>
            <td>{{ $b->no }}</td>
            <td>{{ $b->nama }}</td>
            <td>
                <div class="aksi">
                    <a href="{{ route('master.role', ['edit' => $b->no]) }}" class="btn-sm btn-edit">Edit</a>
                    <form method="POST" action="{{ route('master.role.destroy', $b->no) }}"
                          onsubmit="return confirm('Hapus role {{ $b->nama }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-sm btn-hapus">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="3" class="kosong">Belum ada data role.</td></tr>
        @endforelse
    </table>
    </div>
@endsection
