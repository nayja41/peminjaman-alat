<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f4f6;
            overflow-x: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            min-height: 100vh;
            background: #1f2937;
            color: #e5e7eb;
            transition: all 0.3s ease;
            padding-top: 20px;
        }

        .sidebar h4 {
            color: #f9fafb;
            font-weight: 600;
            text-align: center;
            margin-bottom: 25px;
            letter-spacing: 1px;
        }

        .nav-link {
            color: #cbd5e1;
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .nav-link i {
            font-size: 1.2rem;
        }

        .nav-link:hover {
            background: #2563eb;
            color: #fff;
            transform: translateX(5px);
        }

        .nav-link.active {
            background: #3b82f6;
            color: #fff;
            box-shadow: 0 4px 12px rgba(59,130,246,0.4);
        }

        /* TOPBAR */
        .topbar {
            background: #fff;
            padding: 12px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-dropdown img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* MAIN */
        main {
            background: #ffffff;
            border-radius: 16px;
            padding: 25px;
            min-height: 85vh;
            box-shadow: 0 8px 30px rgba(0,0,0,0.06);
            transition: all 0.3s ease;
        }

        main h2 {
            font-weight: 600;
            margin-bottom: 15px;
        }

        /* BUTTON */
        .btn {
            border-radius: 6px;
        }

        /* Sidebar Collapse Desktop */
        .sidebar-collapsed {
            width: 80px !important;
        }

        .sidebar-collapsed h4,
        .sidebar-collapsed .nav-link span {
            display: none;
        }

        .sidebar-collapsed .nav-link {
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                z-index: 1050;
                width: 250px;
                left: -250px;
            }

            .sidebar.show {
                left: 0;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse p-3" id="sidebarMenu">
            <h4>Admin</h4>

            <ul class="nav flex-column gap-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                       href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"
                       href="{{ route('admin.kategori.index') }}">
                        <i class="bi bi-tags"></i>
                        <span>Kategori</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.alat.*') ? 'active' : '' }}"
                       href="{{ route('admin.alat.index') }}">
                        <i class="bi bi-box-seam"></i>
                        <span>Alat</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}"
                       href="{{ route('admin.peminjaman.index') }}">
                        <i class="bi bi-journal-text"></i>
                        <span>Peminjaman</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}"
                       href="{{ route('admin.pengembalian.index') }}">
                        <i class="bi bi-arrow-return-left"></i>
                        <span>Pengembalian</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}"
                       href="{{ route('admin.user.index') }}">
                        <i class="bi bi-people"></i>
                        <span>User</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.log.*') ? 'active' : '' }}"
                       href="{{ route('admin.log.index') }}">
                        <i class="bi bi-clipboard-data"></i>
                        <span>Log Aktivitas</span>
                    </a>
                </li>
                <li class="nav-item mt-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-light w-100">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </nav>

        <!-- MAIN -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

            <!-- TOPBAR -->
            <div class="topbar">
                <div class="d-flex align-items-center">
                    <button class="btn btn-sm btn-outline-primary me-2 d-none d-md-inline"
                            onclick="toggleDesktopSidebar()">
                        <i class="bi bi-list"></i>
                    </button>

                    <button class="btn btn-sm btn-outline-primary d-md-none"
                            onclick="toggleSidebar()">
                        <i class="bi bi-list"></i>
                    </button>

                    <strong>@yield('title')</strong>
                </div>

                {{-- <div class="dropdown user-dropdown">
                    <a class="d-flex align-items-center text-decoration-none dropdown-toggle"
                       href="#" role="button" data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}"
                             alt="User">
                        <span class="ms-2">{{ auth()->user()->name }}</span>
                    </a>

                    {{-- <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul> 
                </div>--}}
            </div>

            @yield('content')

        </main>

    </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
    function toggleSidebar() {
        document.getElementById('sidebarMenu').classList.toggle('show');
    }

    function toggleDesktopSidebar() {
        document.getElementById('sidebarMenu').classList.toggle('sidebar-collapsed');
    }
</script>

@yield('scripts')

</body>
</html>