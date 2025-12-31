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
        <a href="{{ route('admin.laporan.index') }}"
            class="{{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
            Laporan
        </a>


        <a href="{{ route('logout') }}" class="logout-link">Logout</a>
    </div>


    <!-- Konten Utama -->
    <div class="content">
        <div class="navbar-top d-flex justify-content-between align-items-center mb-4">
            <h3 class="m-0 fw-semibold">Selamat Datang, {{ session('user')->nama ?? 'Admin' }}</h3>
            <span class="badge bg-primary px-3 py-2">Admin</span>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card p-4 shadow-sm border-0">
                    <h5 class="fw-semibold mb-2">Total Pilot</h5>
                    <h2 class="text-primary fw-bold">{{ $totalPilots }}</h2>
                    <small class="text-muted">Pilot aktif saat ini: {{ $activePilots }}</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 shadow-sm border-0">
                    <h5 class="fw-semibold mb-2">🟢 Pilot Pesawat Aktif</h5>
                    <h2 class="text-success fw-bold">{{ $activePlanePilots }}</h2>
                    <small class="text-muted">Sedang aktif bertugas</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 shadow-sm border-0">
                    <h5 class="fw-semibold mb-2">🟢 Pilot Helikopter Aktif</h5>
                    <h2 class="text-success fw-bold">{{ $activeHeliPilots }}</h2>
                    <small class="text-muted">Sedang aktif bertugas</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 shadow-sm border-0">
                    <h5 class="fw-semibold mb-2">🔴 Pilot Tidak Aktif</h5>
                    <h2 class="text-danger fw-bold">{{ $inactivePilots }}</h2>
                    <small class="text-muted">Belum aktif</small>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 shadow-sm border-0">
                    <h5 class="fw-semibold mb-2">🛩️ Pilot Pesawat</h5>
                    <h2 class="text-info fw-bold">{{ $pilotPesawat }}</h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 shadow-sm border-0">
                    <h5 class="fw-semibold mb-2">🚁 Pilot Helikopter</h5>
                    <h2 class="text-warning fw-bold">{{ $pilotHelikopter }}</h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card p-4 shadow-sm border-0">
                    <h5 class="fw-semibold mb-2">Laporan Masuk</h5>
                    <h2 class="text-danger fw-bold">{{ $laporanMenunggu }}</h2>
                    <small class="text-muted">Menunggu verifikasi</small>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card p-4 shadow-sm border-0">
                    <h5 class="fw-semibold mb-3">📅 Jadwal Penerbangan Minggu Ini ({{ $totalJadwalMingguIni }})</h5>

                    <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                        <table class="table table-bordered table-sm mb-0 align-middle">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Penerbangan</th>
                                    <th>Waktu Berangkat</th>
                                    <th>Tujuan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($jadwalMingguIni as $i => $jadwal)
                                <tr
                                    @if(\Carbon\Carbon::parse($jadwal->waktu_berangkat)->isToday())
                                    style="background-color: #fff9e6;"
                                    @endif
                                    >
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $jadwal->kode_penerbangan }}</td>
                                    <td>{{ \Carbon\Carbon::parse($jadwal->waktu_berangkat)->format('d M Y H:i') }}</td>
                                    <td>{{ $jadwal->tujuan }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Tidak ada jadwal minggu ini.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


        </div>

        <div class="alert alert-primary mt-5 border-0 shadow-sm">
            <strong>Info:</strong> Ini adalah halaman dashboard admin. Anda dapat mengelola data pilot dan jadwal penerbangan.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>