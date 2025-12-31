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

    <!-- 🧭 PWA Config -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#0d6efd">
    <link rel="apple-touch-icon" href="/icons/location.png">
    <meta name="apple-mobile-web-app-capable" content="yes">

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

    <!-- Konten -->
    <div class="container my-5">
        @yield('content')
    </div>

    <footer>
        <small>© {{ date('Y') }} Sistem Penerbangan | Pilot Panel</small>
    </footer>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/pilot-dashboard.js') }}"></script>

    <!-- 🧠 PWA Service Worker -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function() {
                navigator.serviceWorker.register('/service-worker.js')
                    .then(function(registration) {
                        console.log('Service Worker terdaftar dengan scope:', registration.scope);
                    })
                    .catch(function(error) {
                        console.log('Service Worker gagal didaftarkan:', error);
                    });
            });
        }
    </script>

</body>

</html>