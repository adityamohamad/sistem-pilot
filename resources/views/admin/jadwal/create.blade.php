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
            <h3 class="m-0 fw-semibold">Tambah Jadwal Penerbangan</h3>
            <span class="badge bg-primary px-3 py-2">Admin</span>
        </div>

        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.jadwal.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Pilot</label>
                <select name="pilot_id" class="form-select" required>
                    <option value="">-- Pilih Pilot --</option>
                    @foreach($pilots as $p)
                    <option value="{{ $p->id }}">{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Kode Penerbangan</label>
                <input type="text" name="kode_penerbangan" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Tujuan</label>
                <input type="text" name="tujuan" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Waktu Berangkat</label>
                <input type="datetime-local" name="waktu_berangkat" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Waktu Tiba</label>
                <input type="datetime-local" name="waktu_tiba" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="dijadwalkan">Dijadwalkan</option>
                    <option value="berlangsung">Berlangsung</option>
                    <option value="selesai">Selesai</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>