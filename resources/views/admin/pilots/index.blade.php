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
            <h3 class="m-0 fw-semibold">Daftar Pilot</h3>
            <span class="badge bg-primary px-3 py-2">Admin</span>
        </div>

        <!-- Form Filter & Search -->
        <form method="GET" action="{{ route('admin.pilots.index') }}" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama / email / lisensi...">
            </div>
            <div class="col-md-3">
                <select name="jenis_lisensi" class="form-select">
                    <option value="">-- Semua Lisensi --</option>
                    <option value="PPL" {{ request('jenis_lisensi') == 'PPL' ? 'selected' : '' }}>PPL</option>
                    <option value="CPL" {{ request('jenis_lisensi') == 'CPL' ? 'selected' : '' }}>CPL</option>
                    <option value="ATPL" {{ request('jenis_lisensi') == 'ATPL' ? 'selected' : '' }}>ATPL</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak aktif" {{ request('status') == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="tipe_pilot" class="form-select me-2">
                    <option value="">Semua Tipe</option>
                    <option value="pesawat" {{ request('tipe_pilot') == 'pesawat' ? 'selected' : '' }}>Pesawat</option>
                    <option value="helikopter" {{ request('tipe_pilot') == 'helikopter' ? 'selected' : '' }}>Helikopter</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">🔍 Cari</button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('admin.pilots.index') }}" class="btn btn-secondary w-100">🔄 Reset</a>
            </div>
        </form>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ route('admin.pilots.create') }}" class="btn btn-primary">Tambah Pilot</a>
        </div>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-striped table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Jenis License</th>
                    <th>License Number</th>
                    <th>Tipe Pilot</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pilots as $index => $pilot)
                <tr>
                    <td>{{ $pilots->firstItem() + $index }}</td>
                    <td>{{ $pilot->nama }}</td>
                    <td>{{ $pilot->jenis_lisensi }}</td>
                    <td>{{ $pilot->license_number }}</td>
                    <td>{{ $pilot->tipe_pilot }}</td>
                    <td>
                        <span class="badge {{ $pilot->status == 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                            {{ ucfirst($pilot->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.pilots.edit', $pilot->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <a href="{{ route('admin.pilots.delete', $pilot->id) }}" class="btn btn-danger btn-sm" onclick="return confirm('Hapus pilot ini?')">Hapus</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="text-muted small">
                Menampilkan {{ $pilots->firstItem() }} hingga {{ $pilots->lastItem() }} dari total {{ $pilots->total() }} pilot
            </div>
            <div>
                {{ $pilots->links('pagination::simple-bootstrap-5') }}
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>