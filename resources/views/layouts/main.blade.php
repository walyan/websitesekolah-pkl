<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>SMK Telkom Purwokerto</title>

    <!-- Link ke CSS terpisah -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Font Google -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <header class="navbar fade-in-down">
        <nav class="nav-inner container">
            <ul class="nav-left">
                <li><a href="{{ route('beranda') }}">Beranda</a></li>
                <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
                <li><a href="{{ route('program') }}">Program</a></li>
            </ul>

            <div class="nav-logo">
                <a href="{{ route('beranda') }}">
                    <img src="{{ asset('image/logo-smk.png') }}" alt="Logo SMK Telkom" class="logo-img" />
                </a>
            </div>

            <ul class="nav-right">
                <li><a href="{{ route('alumni') }}">Alumni</a></li>
                <li><a href="{{ route('hubungi') }}">Hubungi Kami</a></li>
            </ul>
        </nav>
    </header>

    <!-- Konten -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            © {{ date('Y') }} SMK Telkom Purwokerto. All Rights Reserved.
        </div>
    </footer>
</body>
</html>
