<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Surat Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f7fc;
        }

        .container {
            max-width: 1200px;
            margin-top: 30px;
        }

        .table th {
            background: #1a3c6e;
            color: white;
        }

        .badge-masuk {
            background: #28a745;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
        }

        .badge-keluar {
            background: #dc3545;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('surat.index') }}">📋 Agenda Surat</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('surat.index') ? 'active' : '' }}"
                            href="{{ route('surat.index') }}">📊 Semua Surat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('surat.masuk') ? 'active' : '' }}"
                            href="{{ route('surat.masuk') }}">📥 Surat Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('surat.keluar') ? 'active' : '' }}"
                            href="{{ route('surat.keluar') }}">📤 Surat Keluar</a>
                    </li>
                    @if(Auth::check() && Auth::user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('log.index') ? 'active' : '' }}"
                                href="{{ route('log.index') }}">📜 Log Aktivitas</a>
                        </li>
                    @endif
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-white me-2">
                        👋 {{ Auth::user()->name }} ({{ Auth::user()->role }})
                    </span>
                    @if(Auth::check() && Auth::user()->role === 'admin')
                        <a href="{{ route('surat.create') }}" class="btn btn-success btn-sm me-2">+ Tambah</a>
                    @endif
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
        <h2>📋 Buku Agenda Surat Digital</h2>
        <hr>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Surat</th>
                        <th>Jenis</th>
                        <th>Pengirim / Penerima</th>
                        <th>Perihal</th>
                        <th>Tanggal</th>
                        @if(Auth::check() && Auth::user()->role === 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($surats as $index => $surat)
                        <tr>
                            <td>{{ $surats->firstItem() + $index }}</td>
                            <td><strong>{{ $surat->nomor_surat }}</strong></td>
                            <td>
                                <span class="{{ $surat->jenis_surat == 'Masuk' ? 'badge-masuk' : 'badge-keluar' }}">
                                    {{ $surat->jenis_surat }}
                                </span>
                            </td>
                            <td>{{ $surat->pengirim_penerima }}</td>
                            <td>{{ Str::limit($surat->perihal, 40) }}</td>
                            <td>{{ date('d-m-Y', strtotime($surat->tanggal_surat)) }}</td>
                            @if(Auth::check() && Auth::user()->role === 'admin')
                                <td>
                                    <a href="{{ route('surat.edit', $surat->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('surat.destroy', $surat->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::check() && Auth::user()->role === 'admin' ? '7' : '6' }}"
                                class="text-center py-4">
                                <span class="text-muted">Belum ada data surat.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-between align-items-center mt-3">
            <span class="text-muted">
                Menampilkan {{ $surats->firstItem() ?? 0 }} - {{ $surats->lastItem() ?? 0 }} dari {{ $surats->total() }}
                data
            </span>
            {{ $surats->links() }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>