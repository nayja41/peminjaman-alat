<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petugas - @yield('title')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f4f6;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            min-height: 100vh;
            background: #1e3a8a; /* dark blue */
            color: #e5e7eb;
            transition: all 0.3s ease;
            padding-top: 20px;
        }

        .sidebar h4 {
            color: #f9fafb;
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            font-weight: 500;
            border-radius: 8px;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link i {
            font-size: 1.2rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #2563eb;
            color: #fff;
            transform: translateX(5px);
        }

        .sidebar form button {
            text-align: left;
            width: 100%;
        }

        /* Main content */
        main {
            padding: 2rem;
        }

        main h3 {
            font-weight: 600;
            margin-bottom: 20px;
        }

        main .card {
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.06);
        }

        /* Toggle sidebar button for mobile */
        .toggle-sidebar-btn {
            cursor: pointer;
            display: none;
            font-weight: 600;
            font-size: 1.1rem;
            color: #1e3a8a;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                z-index: 1030;
                width: 250px;
                left: -250px;
            }
            .sidebar.show {
                left: 0;
            }
            .toggle-sidebar-btn {
                display: inline-block;
                margin-bottom: 15px;
            }
            main {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse" id="sidebarMenu">
            <div class="p-3">
                <h4>Petugas</h4>
                <ul class="nav flex-column gap-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}" href="{{ route('petugas.dashboard') }}">
                            <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('petugas.peminjaman.*') ? 'active' : '' }}" href="{{ route('petugas.peminjaman.index') }}">
                            <i class="bi bi-check2-circle"></i> <span>Persetujuan Peminjaman</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('petugas.pengembalian.*') ? 'active' : '' }}" href="{{ route('petugas.pengembalian.index') }}">
                            <i class="bi bi-arrow-return-left"></i> <span>Pengembalian</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('petugas.laporan.*') ? 'active' : '' }}" href="{{ route('petugas.laporan.index') }}">
                            <i class="bi bi-clipboard-data"></i> <span>Laporan</span>
                        </a>
                    </li>

                    <li class="nav-item mt-3">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link text-start text-white p-0">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 col-lg-10 px-md-4 py-4">
            <span class="toggle-sidebar-btn d-md-none mb-3" onclick="toggleSidebar()">
                <i class="bi bi-list"></i> Menu
            </span>

            <h3>@yield('title')</h3>

            <div class="card border-0">
                <div class="card-body">
                    @yield('content')
                </div>
            </div>
        </main>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('sidebarMenu').classList.toggle('show');
    }
</script>

</body>
</html>