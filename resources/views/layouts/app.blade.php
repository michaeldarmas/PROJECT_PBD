@php
    use App\Support\HakAkses;
    $auth = session('auth_user');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Toko Material Mantap</title>
    <link rel="stylesheet" href="{{ asset('css/pbd.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <div class="brand">
                <a href="{{ route('dashboard') }}">Toko Material Mantap</a>
                <small>
                    Login sebagai: <strong>{{ $auth['username'] ?? '-' }}</strong>
                    &bull; Role: <strong>{{ $auth['nama_role'] ?? '-' }}</strong>
                </small>
            </div>

            <nav class="nav-tengah" aria-label="Navigasi Utama">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'aktif' : '' }}">Dashboard</a>

                @if (HakAkses::bisaLihat('satuan') || HakAkses::bisaLihat('role') || HakAkses::bisaLihat('user') || HakAkses::bisaLihat('margin') || HakAkses::bisaLihat('barang') || HakAkses::bisaLihat('vendor'))
                    <span class="nav-pemisah"></span>
                @endif

                @if (HakAkses::bisaLihat('satuan'))
                    <a href="{{ route('master.satuan') }}" class="{{ request()->routeIs('master.satuan') ? 'aktif' : '' }}">Satuan</a>
                @endif
                @if (HakAkses::bisaLihat('role'))
                    <a href="{{ route('master.role') }}" class="{{ request()->routeIs('master.role') ? 'aktif' : '' }}">Role</a>
                @endif
                @if (HakAkses::bisaLihat('user'))
                    <a href="{{ route('master.user') }}" class="{{ request()->routeIs('master.user') ? 'aktif' : '' }}">User</a>
                @endif
                @if (HakAkses::bisaLihat('margin'))
                    <a href="{{ route('master.margin') }}" class="{{ request()->routeIs('master.margin') ? 'aktif' : '' }}">Margin Penjualan</a>
                @endif
                @if (HakAkses::bisaLihat('barang'))
                    <a href="{{ route('barang.index') }}" class="{{ request()->routeIs('barang.*') ? 'aktif' : '' }}">Barang</a>
                @endif
                @if (HakAkses::bisaLihat('vendor'))
                    <a href="{{ route('vendor.index') }}" class="{{ request()->routeIs('vendor.*') ? 'aktif' : '' }}">Vendor</a>
                @endif

                @if (HakAkses::bisaLihat('pengadaan') || HakAkses::bisaLihat('penerimaan') || HakAkses::bisaLihat('penjualan') || HakAkses::bisaLihat('retur'))
                    <span class="nav-pemisah"></span>
                @endif

                @if (HakAkses::bisaLihat('pengadaan'))
                    <a href="{{ route('pengadaan.index') }}" class="{{ request()->routeIs('pengadaan.*') ? 'aktif' : '' }}">Pengadaan</a>
                @endif
                @if (HakAkses::bisaLihat('penerimaan'))
                    <a href="{{ route('penerimaan.index') }}" class="{{ request()->routeIs('penerimaan.*') ? 'aktif' : '' }}">Penerimaan</a>
                @endif
                @if (HakAkses::bisaLihat('penjualan'))
                    <a href="{{ route('penjualan.index') }}" class="{{ request()->routeIs('penjualan.*') ? 'aktif' : '' }}">Penjualan</a>
                @endif
                @if (HakAkses::bisaLihat('retur'))
                    <a href="{{ route('retur.index') }}" class="{{ request()->routeIs('retur.*') ? 'aktif' : '' }}">Retur</a>
                @endif

                @if (HakAkses::bisaLihat('kartu_stok'))
                    <span class="nav-pemisah"></span>
                    <a href="{{ route('kartu-stok.index') }}" class="{{ request()->routeIs('kartu-stok.*') ? 'aktif' : '' }}">Kartu Stok</a>
                @endif

                <span class="nav-pemisah"></span>
                <span class="nav-pemisah"></span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;margin:0"
                      data-user="{{ $auth['username'] ?? 'akun ini' }}"
                      onsubmit="return confirm('Yakin ingin logout dari ' + this.dataset.user + '?')">
                    @csrf
                    <button type="submit" style="background:#dc2626;color:#fff;padding:6px 13px;font-size:0.84rem;border-radius:6px;border:0;cursor:pointer;font-weight:600">
                        Logout ({{ $auth['username'] ?? 'Keluar' }})
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <main>
        @if (session('pesan'))
            <div class="alert sukses">{{ session('pesan') }}</div>
        @endif
        @if (session('error'))
            <div class="alert error">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert error">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
