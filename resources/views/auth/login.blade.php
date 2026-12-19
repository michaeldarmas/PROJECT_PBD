<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toko Material Mekel Ganteng</title>
    <link rel="stylesheet" href="{{ asset('css/pbd.css') }}">
    <style>
        .login-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background: linear-gradient(160deg, #1f2428 0%, #2d343a 100%);
        }
        .login-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 12px;
            border-top: 4px solid var(--utama);
            padding: 28px 26px;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.25);
        }
        .login-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .login-header h1 {
            font-size: 1.4rem;
            margin: 0 0 4px;
            color: var(--header);
        }
        .login-header p {
            margin: 0;
            font-size: 0.85rem;
            color: var(--muted);
        }
        .field {
            margin-bottom: 14px;
        }
        .field label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--header);
        }
        .field input, .field select {
            width: 100%;
            padding: 10px 12px;
        }
        .btn-login {
            width: 100%;
            padding: 10px;
            font-size: 0.98rem;
            margin-top: 4px;
        }
        .demo-box {
            margin-top: 22px;
            padding-top: 16px;
            border-top: 1px dashed var(--garis);
        }
        .demo-box h3 {
            margin: 0 0 8px;
            font-size: 0.82rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .demo-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .demo-btn {
            background: #fff7ed;
            color: #9a3412;
            border: 1px solid #fed7aa;
            padding: 5px 10px;
            font-size: 0.78rem;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
        }
        .demo-btn:hover {
            background: #ffedd5;
        }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="login-card">
            <div class="login-header">
                <h1>Toko Material Mekel Ganteng</h1>
                <p>Silakan pilih role dan masuk ke sistem</p>
            </div>

            @if (session('pesan'))
                <div class="alert sukses">{{ session('pesan') }}</div>
            @endif
            @if (session('error'))
                <div class="alert error">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.proses') }}">
                @csrf

                <div class="field">
                    <label for="idrole">Pilih Role</label>
                    <select name="idrole" id="idrole" required>
                        <option value="">-- Pilih Role Anda --</option>
                        @foreach ($daftarRole as $r)
                            <option value="{{ $r->idrole }}"
                                @selected((string) old('idrole') === (string) $r->idrole)>
                                {{ $r->nama_role }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" placeholder="Masukkan username"
                           value="{{ old('username') }}" required>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn-login">Masuk Sistem</button>
            </form>

            @if (count($akunDemo) > 0)
            <div class="demo-box">
                <h3>Isi Cepat Akun Demo (Klik Role)</h3>
                <div class="demo-list">
                    @foreach ($akunDemo as $a)
                        <button type="button" class="demo-btn"
                                onclick="isiAkun('{{ $a->idrole }}', '{{ $a->username }}', '{{ $a->password }}')">
                            {{ $a->nama_role }} ({{ $a->username }})
                        </button>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    <script>
        function isiAkun(roleId, username, password) {
            document.getElementById('idrole').value = roleId;
            document.getElementById('username').value = username;
            document.getElementById('password').value = password;
        }
    </script>
</body>
</html>
