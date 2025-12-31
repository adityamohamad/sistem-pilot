<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Sistem Pilot</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center mb-4">✈️ Admin Panel</h4>

        <a href="{{ route('admin.dashboard') }}"
            class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('admin.pilots.index') }}"
            class="{{ request()->routeIs('admin.pilots.*') ? 'active' : '' }}">
            Data Pilot
        </a>

        <a href="{{ route('admin.jadwal.index') }}"
            class="{{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
            Jadwal
        </a>

        <a href="#" class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
            Laporan
        </a>

        <a href="{{ route('logout') }}" class="logout-link">Logout</a>
    </div>

    <!-- Konten Utama -->
    <div class="content">
        <div class="navbar-top d-flex justify-content-between align-items-center mb-4">
            <h3>📋 Daftar Laporan Pilot</h3>
            <span class="badge bg-primary px-3 py-2">Admin</span>
        </div>
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered align-middle">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama Pilot</th>
                    <th>Tipe Pilot</th>
                    <th>Status</th>
                    <th>Total Laporan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pilots as $index => $pilot)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $pilot->nama }}</td>
                    <td>{{ ucfirst($pilot->tipe_pilot) }}</td>
                    <td>
                        <span class="badge {{ $pilot->status == 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($pilot->status) }}
                        </span>
                    </td>
                    <td>{{ $pilot->laporan->count() }}</td>
                    <td>
                        <a href="{{ route('admin.laporan.show', $pilot->id) }}" class="btn btn-sm btn-primary">
                            Lihat Laporan
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">Belum ada laporan dari pilot.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>