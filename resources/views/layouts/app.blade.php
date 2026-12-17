<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KosFinder UIN Samata')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-[#f8f9fa] text-gray-800 flex flex-col min-h-screen">

    <!-- Navbar Hijau Tua -->
    <nav class="bg-[#1b4332] text-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2.5 font-bold text-lg">
                <span class="bg-white text-[#1b4332] w-8 h-8 rounded flex items-center justify-center font-extrabold">K</span>
                <span>KosFinder UIN Samata</span>
            </a>
            <div class="flex items-center gap-6 text-sm">
                <a href="/" class="hover:text-emerald-200">Beranda</a>
                <a href="/#jelajahi" class="hover:text-emerald-200">Jelajahi Kos</a>
                <a href="/tentang" class="hover:text-emerald-200">Tentang</a>
                <a href="/admin/login" id="nav-admin-btn" class="bg-white text-[#1b4332] px-4 py-1.5 rounded-md font-semibold hover:bg-gray-100">
                    Login Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-6 text-center text-xs text-gray-500 border-t bg-white mt-10">
        © 2026 KosFinder UIN Samata. Data kos berasal dari observasi langsung kelompok. Peta © kontributor OpenStreetMap.
    </footer>

    <script>
        // Jika sudah login, tombol Login Admin otomatis mengarah ke Dashboard
        if (localStorage.getItem('admin_token')) {
            const btn = document.getElementById('nav-admin-btn');
            btn.href = '/admin/dashboard';
            btn.textContent = 'Dashboard Admin';
        }
    </script>
    @yield('scripts')
</body>
</html>