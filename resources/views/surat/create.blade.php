<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Surat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f7fc;
            min-height: 100vh;
            padding: 20px;
        }

        .container-form {
            max-width: 600px;
            width: 100%;
            background: white;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin: 30px auto;
        }

        h1 {
            color: #1a3c6e;
            font-size: 24px;
            margin-bottom: 25px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #333;
            font-size: 14px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            transition: border 0.3s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #1a3c6e;
            outline: none;
        }

        textarea {
            min-height: 80px;
            resize: vertical;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            flex: 1;
        }

        .btn-primary {
            background: #1a3c6e;
            color: white;
        }

        .btn-primary:hover {
            background: #2a5a9e;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 4px;
            display: block;
        }
    </style>
</head>

<body>

    <!-- ✅ NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">📋 Agenda Surat</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('surat.index') }}">📊 Semua Surat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('surat.masuk') }}">📥 Surat Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('surat.keluar') }}">📤 Surat Keluar</a>
                    </li>
                    @if(Auth::check() && Auth::user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('log.index') }}">📜 Log Aktivitas</a>
                        </li>
                    @endif
                </ul>
                <span class="navbar-text text-white me-3">
                    👋 Halo, {{ Auth::user()->name ?? 'Guest' }} ({{ Auth::user()->role ?? 'guest' }})
                </span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- ✅ FORM -->
    <div class="container-form">
        <h1>📩 Tambah Surat Masuk / Keluar</h1>

        <form action="{{ route('surat.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nomor Surat</label>
                <input type="text" name="nomor_surat" placeholder="Contoh: 02/SMK/2026" value="{{ old('nomor_surat') }}"
                    required>
                @error('nomor_surat') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Jenis Surat</label>
                <select name="jenis_surat" required>
                    <option value="Masuk" {{ old('jenis_surat') == 'Masuk' ? 'selected' : '' }}>Surat Masuk</option>
                    <option value="Keluar" {{ old('jenis_surat') == 'Keluar' ? 'selected' : '' }}>Surat Keluar</option>
                </select>
            </div>

            <div class="form-group">
                <label>Pengirim / Penerima Tujuan</label>
                <input type="text" name="pengirim_penerima" placeholder="Nama Instansi / Perorangan"
                    value="{{ old('pengirim_penerima') }}" required>
                @error('pengirim_penerima') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Perihal</label>
                <textarea name="perihal" placeholder="Isi ringkas perihal surat..."
                    required>{{ old('perihal') }}</textarea>
                @error('perihal') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label>Tanggal Surat</label>
                <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat') }}" required>
                @error('tanggal_surat') <span class="error">{{ $message }}</span> @enderror
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">💾 Simpan Catatan Surat</button>
                <a href="{{ route('surat.index') }}" class="btn btn-secondary">⬅ Kembali</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>