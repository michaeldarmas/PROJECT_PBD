@extends('layouts.app')
@section('title', $judul)

@section('content')
    <h1>{{ $judul }}</h1>
    <p class="muted">Data dari view <code>{{ $sumber }}</code>.</p>

    <div class="tabel-wrap">
    <table>
        <tr>
            @foreach ($kolom as $label)
                <th>{{ $label }}</th>
            @endforeach
        </tr>
        @forelse ($baris as $b)
        <tr>
            @foreach ($kolom as $key => $label)
                <td>
                    @if ($key === 'status')
                        <span class="badge {{ $b->$key === 'Aktif' ? 'hijau' : 'abu' }}">{{ $b->$key }}</span>
                    @else
                        {{ $b->$key ?? '-' }}
                    @endif
                </td>
            @endforeach
        </tr>
        @empty
        <tr><td colspan="{{ count($kolom) }}" class="kosong">Belum ada data.</td></tr>
        @endforelse
    </table>
    </div>
@endsection
