<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7fb">
    <title>@yield('title', 'Beranda') · SiswaKita</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark">S</span>
                <span class="brand-copy"><strong>SiswaKita</strong><small>Panel sekolah</small></span>
            </a>

            <p class="nav-label">MENU UTAMA</p>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1z"/></svg>
                    <span>Beranda</span>
                </a>
                <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6-7.5a4 4 0 0 1 0 7.75M20 21v-2a4 4 0 0 0-3-3.87"/></svg>
                    <span>Data siswa</span>
                    <span class="nav-count">{{ \App\Models\Student::count() }}</span>
                </a>
            </nav>

            <div class="sidebar-note">
                <span class="note-icon">i</span>
                <div><strong>Catatan</strong><p>Kelola informasi siswa dengan rapi dan mudah.</p></div>
            </div>
            <div class="sidebar-footer">
                <span class="avatar avatar-small">XI</span>
                <div><strong>Ruang kelas</strong><small>Tahun ajaran 2026</small></div>
            </div>
        </aside>

        <main class="main-area">
            <header class="topbar">
                <div class="breadcrumb"><span>Workspace</span><span class="breadcrumb-separator">/</span><strong>@yield('section', 'Beranda')</strong></div>
                <div class="topbar-right">
                    <span class="status-dot"></span>
                    <span class="online-label">Sistem aktif</span>
                    <span class="avatar avatar-user">AD</span>
                </div>
            </header>

            <div class="page-content">
                @if (session('success'))
                    <div class="alert alert-success" role="status">
                        <span class="alert-check">✓</span>
                        <span>{{ session('success') }}</span>
                        <button class="alert-dismiss" type="button" aria-label="Tutup notifikasi" onclick="this.parentElement.remove()">×</button>
                    </div>
                @endif

                @yield('content')

                <footer class="page-footer">
                    <span>© {{ date('Y') }} SiswaKita</span>
                    <span>Aplikasi manajemen data siswa</span>
                </footer>
            </div>
        </main>
    </div>
</body>
</html>
