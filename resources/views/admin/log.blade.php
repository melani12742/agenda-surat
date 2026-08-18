<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas - Agenda Surat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f7fc;
        }

        .container {
            max-width: 1100px;
            margin-top: 30px;
        }

        .table th {
            background: #1a3c6e;
            color: white;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('surat.index') }}">📋 Agenda Surat</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('surat.index') }}">📊 Semua Surat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('surat.masuk') }}">📥 Surat Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('surat.keluar') }}">📤 Surat Keluar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('log.index') }}">📜 Log Aktivitas</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-white me-2">👋 {{ Auth::user()->name }} ({{ Auth::user()->role }})</span>
                    <a href="{{ route('surat.create') }}" class="btn btn-success btn-sm me-2">+ Tambah</a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <div class="container">
        <h2>📜 Log Aktivitas Pengguna</h2>
        <hr>
        <p class="text-muted">Menampilkan semua aktivitas yang dilakukan oleh pengguna.</p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Aktivitas</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $index => $log)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $log->username }}</strong></td>
                            <td>{{ $log->aktivitasi }}</td>
                            <td>{{ $log->created_at->format('d-m-Y H:i:s') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">
                                <span class="text-muted">Belum ada aktivitas.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <a href="{{ route('surat.index') }}" class="btn btn-secondary">⬅ Kembali ke Dashboard</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>