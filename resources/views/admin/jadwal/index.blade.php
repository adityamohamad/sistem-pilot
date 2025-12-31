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
            <h3>📅 Jadwal Penerbangan</h3>
            <span class="badge bg-primary px-3 py-2">Admin</span>
        </div>

        {{-- 🔍 Form Filter --}}
        <form method="GET" action="{{ route('admin.jadwal.index') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" name="pilot" class="form-control" placeholder="Cari nama pilot..." value="{{ request('pilot') }}">
            </div>
            <div class="col-md-3">
                <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
            </div>
            <div class="col-md-3">
                <select name="jenis_pesawat" class="form-select">
                    <option value="">Semua Jenis Pesawat</option>
                    @foreach($jenisPesawatList as $jenis)
                    <option value="{{ $jenis }}" {{ request('jenis_pesawat') == $jenis ? 'selected' : '' }}>
                        {{ $jenis }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100" type="submit">Filter</button>
            </div>
        </form>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary mb-3">+ Tambah Jadwal</a>
        </div>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered align-middle">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Pilot</th>
                    <th>Kode</th>
                    <th>Tujuan</th>
                    <th>Waktu Berangkat</th>
                    <th>Waktu Tiba</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwal as $index => $j)
                <tr>
                    <td>{{ $jadwal->firstItem() + $index }}</td>
                    <td>{{ $j->pilot->nama ?? '-' }}</td>
                    <td>{{ $j->kode_penerbangan }}</td>
                    <td>{{ $j->tujuan }}</td>
                    <td>{{ $j->waktu_berangkat }}</td>
                    <td>{{ $j->waktu_tiba }}</td>
                    <td>
                        <span class="badge bg-{{ $j->status == 'selesai' ? 'success' : ($j->status == 'berlangsung' ? 'warning' : 'secondary') }}">
                            {{ ucfirst($j->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.jadwal.edit', $j->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <a href="{{ route('admin.jadwal.delete', $j->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Hapus jadwal ini?')">Hapus</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada data jadwal</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted small">
                Menampilkan {{ $jadwal->firstItem() }} hingga {{ $jadwal->lastItem() }} dari total {{ $jadwal->total() }} jadwal
            </div>
            <div>
                {{ $jadwal->links('pagination::simple-bootstrap-5') }}
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>