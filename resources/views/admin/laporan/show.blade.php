<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penerbangan | {{ $pilot->nama }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center mb-4">✈️ Admin Panel</h4>

        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('admin.pilots.index') }}" class="{{ request()->routeIs('admin.pilots.*') ? 'active' : '' }}">
            Data Pilot
        </a>

        <a href="{{ route('admin.jadwal.index') }}" class="{{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
            Jadwal
        </a>

        <a href="{{ route('admin.laporan.index') }}" class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
            Laporan
        </a>

        <a href="{{ route('logout') }}" class="logout-link">Logout</a>
    </div>

    <!-- Konten Utama -->
    <div class="content">
        <div class="navbar-top d-flex justify-content-between align-items-center mb-4">
            <h3>🧾 Laporan Penerbangan - {{ $pilot->nama }}</h3>
            <span class="badge bg-primary px-3 py-2">Admin</span>
        </div>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered align-middle">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kode Penerbangan</th>
                    <th>Tujuan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporans as $index => $laporan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($laporan->tanggal)->format('d M Y') }}</td>
                    <td>{{ $laporan->jadwal->kode_penerbangan ?? '-' }}</td>
                    <td>{{ $laporan->jadwal->tujuan ?? '-' }}</td>
                    <td>
                        <span class="badge 
                            @if($laporan->status == 'menunggu') bg-warning text-dark
                            @elseif($laporan->status == 'disetujui') bg-success
                            @else bg-secondary
                            @endif">
                            {{ ucfirst($laporan->status) }}
                        </span>
                    </td>
                    <td>
                        <!-- Tombol PDF -->
                        <a href="{{ route('admin.laporan.download', $laporan->id) }}" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-file-earmark-pdf"></i> PDF
                        </a>

                        <!-- Tombol Verifikasi -->
                        @if($laporan->status == 'menunggu')
                        <form action="{{ route('admin.laporan.verifikasi', $laporan->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-sm btn-success">
                                <i class="bi bi-check-circle"></i> Verifikasi
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">Belum ada laporan dari pilot ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary">Kembali ke Daftar Laporan</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>