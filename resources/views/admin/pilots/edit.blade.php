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

<body class="bg-light">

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
            <h3 class="m-0 fw-semibold">✈️ Edit Data Pilot</h3>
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

        <form action="{{ route('admin.pilots.update', $pilot->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Nama Pilot</label>
                <input type="text" name="nama" class="form-control" value="{{ $pilot->nama }}" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ $pilot->email }}" required>
            </div>

            <div class="mb-3">
                <label>Password (opsional)</label>
                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
            </div>

            <div class="mb-3">
                <label for="tipe_pilot" class="form-label">Tipe Pilot</label>
                <select name="tipe_pilot" id="tipe_pilot" class="form-select" required>
                    <option value="pesawat">Pesawat</option>
                    <option value="helikopter">Helikopter</option>
                </select>
            </div>


            <div class="mb-3">
                <label>Nomor Lisensi</label>
                <input type="text" name="license_number" class="form-control" value="{{ $pilot->license_number }}" required>
            </div>

            <div class="mb-3">
                <label>Jenis Lisensi</label>
                <input type="text" name="jenis_lisensi" class="form-control" value="{{ $pilot->jenis_lisensi }}">
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="aktif" {{ $pilot->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="tidak aktif" {{ $pilot->status == 'tidak aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('admin.pilots.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

</body>

</html>