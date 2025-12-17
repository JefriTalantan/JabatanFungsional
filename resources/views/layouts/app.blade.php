<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sistem Jafung') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <style>
        :root {
            --main-orange: #fd7e14;
            /* Warna Utama Orange */
            --dark-orange: #e36802;
            --sidebar-width: 250px;
        }

        body {
            background-color: #f4f6f9;
            font-family: sans-serif;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #343a40;
            /* Dark Sidebar */
            color: white;
            transition: all 0.3s;
            z-index: 1000;
        }

        .sidebar-header {
            background-color: var(--main-orange);
            padding: 20px;
            text-align: center;
            font-weight: bold;
        }

        .sidebar a {
            color: #cfd8dc;
            text-decoration: none;
            display: block;
            padding: 15px 20px;
            border-bottom: 1px solid #454d55;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: var(--dark-orange);
            color: white;
            padding-left: 25px;
            /* Efek geser saat hover */
            transition: 0.2s;
        }

        /* Content Styling */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            width: calc(100% - var(--sidebar-width));
        }

        /* Navbar Styling */
        .top-navbar {
            background-color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 15px 30px;
            margin-bottom: 30px;
            border-top: 3px solid var(--main-orange);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-orange {
            background-color: var(--main-orange);
            color: white;
            border: none;
        }

        .btn-orange:hover {
            background-color: var(--dark-orange);
            color: white;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="sidebar-header">
            Jabatan Fungsional Sistem
        </div>

        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        @if (Auth::user()->role == 'admin')
            <div class="text-muted small fw-bold px-3 mt-3 mb-1">MENU ADMIN</div>

            <a href="{{ route('admin.index') }}"
                class="{{ request()->routeIs('admin.index', 'admin.show', 'admin.update') ? 'active' : '' }}">
                <i class="bi bi-patch-check me-2"></i> Verifikasi Data
                <span class="badge bg-danger float-end rounded-pill" style="font-size: 0.6rem;">!</span>
            </a>

            <a href="{{ route('admin.users.index') }}"
                class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Data Pengguna
            </a>
        @else
            <div class="text-muted small fw-bold px-3 mt-3 mb-1">MENU DOSEN</div>

            <a href="{{ route('pengajuan.index') }}" class="{{ request()->routeIs('pengajuan.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-pdf me-2"></i> Pengajuan Saya
            </a>

            <a href="{{ route('dokumen.index') }}" class="{{ request()->routeIs('dokumen.index') ? 'active' : '' }}">
                <i class="bi bi-archive me-2"></i> Arsip Pribadi
            </a>
        @endif

        <div style="position: absolute; bottom: 20px; width: 100%;">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link text-decoration-none text-light w-100 text-start px-4">
                    <i class="bi bi-box-arrow-left me-2"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">

        <div class="top-navbar rounded">
            <div>
                <h5 class="m-0">Selamat Datang, <strong>{{ Auth::user()->name }}</strong></h5>
            </div>
            <div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <main>
            {{ $slot }}
        </main>

        <footer class="mt-5 text-center text-muted small">
            &copy; {{ date('Y') }} Sistem Informasi Jabatan Fungsional Dosen
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
