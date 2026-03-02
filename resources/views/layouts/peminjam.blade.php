<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peminjam - @yield('title')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(90deg, #4338ca, #6366f1);
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        .navbar-brand {
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .nav-link {
            border-radius: 8px;
            padding: 6px 14px !important;
            transition: 0.2s ease;
        }

        .nav-link:hover {
            background: rgba(255,255,255,0.2);
        }

        .nav-link.active {
            background: rgba(255,255,255,0.3);
            font-weight: 600;
        }

        .card {
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
        }

        .table thead {
            background-color: #f1f5f9;
        }

        .btn {
            border-radius: 10px;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 8px;
            font-weight: 500;
        }

        h4 {
            font-weight: 600;
            color: #1e293b;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand" href="#">
            <i class="bi bi-box-seam"></i> Sistem Peminjaman
        </a>

        <ul class="navbar-nav ms-auto align-items-center">

            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('peminjam.peminjaman.index') ? 'active' : '' }}"
                   href="{{ route('peminjam.peminjaman.index') }}">
                    <i class="bi bi-clipboard-data"></i> Peminjaman Saya
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('peminjam.peminjaman.create') ? 'active' : '' }}"
                   href="{{ route('peminjam.peminjaman.create') }}">
                    <i class="bi bi-plus-circle"></i> Ajukan
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white {{ request()->routeIs('peminjam.alat.index') ? 'active' : '' }}"
                   href="{{ route('peminjam.alat.index') }}">
                    <i class="bi bi-grid"></i> Daftar Alat
                </a>
            </li>

           

            <li class="nav-item">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-light ms-2">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>

        </ul>
    </div>
</nav>

<div class="container my-4">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@yield('scripts')

</body>
</html>