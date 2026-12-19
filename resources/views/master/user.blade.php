@extends('layouts.app')
@section('title', 'Master User')

@section('content')
    <h1>Master User</h1>
    <p class="muted">Menampilkan data dari view <code>v_user</code> serta operasi CRUD raw SQL ke tabel <code>user</code>.</p>

    <form method="POST"
          action="{{ $edit ? route('master.user.update', $edit->iduser) : route('master.user.store') }}"
          class="baris-form">
        @csrf
        @if ($edit)
            @method('PUT')
            <label><strong>Edit User #{{ $edit->iduser }}</strong> (kosongkan password jika tidak ingin diubah)</label>
        @else
            <input type="number" name="iduser" placeholder="ID User" value="{{ old('iduser', $nextId) }}" required>
        @endif

        <input type="text" name="username" maxlength="45" placeholder="Username"
               value="{{ old('username', $edit->username ?? '') }}" required>

        <input type="text" name="password" maxlength="100"
               placeholder="{{ $edit ? 'Password baru (opsional)' : 'Password' }}"
               {{ $edit ? '' : 'required' }}>

        <select name="idrole" required>
            <option value="">-- Pilih Role --</option>
            @foreach ($daftarRole as $r)
                <option value="{{ $r->idrole }}"
                    @selected((string) old('idrole', $edit->idrole ?? '') === (string) $r->idrole)>
                    {{ $r->idrole }} - {{ $r->nama_role }}
                </option>
            @endforeach
        </select>

        <button type="submit">{{ $edit ? 'Simpan Perubahan' : 'Tambah User' }}</button>
        @if ($edit)
            <a href="{{ route('master.user') }}" class="btn-batal">Batal</a>
        @endif
    </form>

    <div class="tabel-wrap">
    <table>
        <tr><th>No</th><th>Username</th><th>Role</th><th>Aksi</th></tr>
        @forelse ($baris as $b)
        <tr>
            <td>{{ $b->no }}</td>
            <td>{{ $b->username }}</td>
            <td>{{ $b->role ?? '-' }}</td>
            <td>
                <div class="aksi">
                    <a href="{{ route('master.user', ['edit' => $b->no]) }}" class="btn-sm btn-edit">Edit</a>
                    <form method="POST" action="{{ route('master.user.destroy', $b->no) }}"
                          onsubmit="return confirm('Hapus user {{ $b->username }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-sm btn-hapus">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
        @empty
        <tr><td colspan="4" class="kosong">Belum ada data user.</td></tr>
        @endforelse
    </table>
    </div>
@endsection
