<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilot Panel | @yield('title')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- CSS Khusus Pilot -->
    <link rel="stylesheet" href="{{ asset('css/pilot-style.css') }}">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('pilot.dashboard') }}">✈️ Panel Pilot</a>
            <div class="ms-auto">
                <a href="{{ route('pilot.dashboard') }}" class="nav-link text-white d-inline">Dashboard</a>
                <a href="{{ route('pilot.jadwal') }}" class="nav-link text-white d-inline ms-3">Jadwal</a>
                <a href="{{ route('pilot.laporan') }}" class="nav-link text-white d-inline ms-3">Laporan</a>
                <a href="{{ route('logout') }}" class="btn btn-light btn-sm ms-4">Logout</a>
            </div>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/pilot-dashboard.js') }}"></script>
</body>

</html>