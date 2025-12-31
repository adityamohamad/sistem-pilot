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
            <h3 class="m-0 fw-semibold">Edit Jadwal Penerbangan</h3>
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

        <form action="{{ route('admin.jadwal.update', $jadwal->id) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Pilot</label>
                <select name="pilot_id" class="form-select" required>
                    @foreach($pilots as $p)
                    <option value="{{ $p->id }}" {{ $p->id == $jadwal->pilot_id ? 'selected' : '' }}>{{ $p->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label>Kode Penerbangan</label>
                <input type="text" name="kode_penerbangan" class="form-control" value="{{ $jadwal->kode_penerbangan }}" required>
            </div>
            <div class="mb-3">
                <label>Tujuan</label>
                <input type="text" name="tujuan" class="form-control" value="{{ $jadwal->tujuan }}" required>
            </div>
            <div class="mb-3">
                <label>Waktu Berangkat</label>
                <input type="datetime-local" name="waktu_berangkat" class="form-control" value="{{ date('Y-m-d\TH:i', strtotime($jadwal->waktu_berangkat)) }}" required>
            </div>
            <div class="mb-3">
                <label>Waktu Tiba</label>
                <input type="datetime-local" name="waktu_tiba" class="form-control" value="{{ date('Y-m-d\TH:i', strtotime($jadwal->waktu_tiba)) }}" required>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-select">
                    @foreach(['dijadwalkan','berlangsung','selesai','dibatalkan'] as $status)
                    <option value="{{ $status }}" {{ $jadwal->status == $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>

</body>

</html>