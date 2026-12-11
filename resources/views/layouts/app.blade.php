<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aneka Jajanan 629')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --orange-dark: #431407;
            --orange-sidebar: #5A1E0A;
            --orange-primary: #EA580C;
            --orange-gradient: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
            --orange-soft: #FFF7ED;
            --orange-badge: #FFEDD5;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FFFBF7;
            margin: 0;
            overflow-x: hidden;
        }

        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 250px;
            background: linear-gradient(180deg, #5A1E0A 0%, #3B1206 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 28px 18px 20px;
            flex-shrink: 0;
        }

        .brand-box {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-icon-wrap {
            width: 64px;
            height: 64px;
            margin: 0 auto 12px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: #FDBA74;
        }

        .brand-title {
            font-weight: 700;
            font-size: 16px;
            line-height: 1.3;
            letter-spacing: 0.3px;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-menu li {
            margin-bottom: 8px;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 16px;
            border-radius: 12px;
            color: #FED7AA;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .nav-link-custom:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .nav-link-custom.active {
            background: #FFF7ED;
            color: #C2410C;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .sidebar-illustration {
            text-align: center;
            padding-top: 20px;
            opacity: 0.95;
        }

        /* Main Area Styling */
        .main-area {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            background: linear-gradient(180deg, #FFF7ED 0%, #FFEDD5 100%);
        }

        .top-banner {
            background: var(--orange-gradient);
            height: 135px;
            padding: 20px 36px;
            display: flex;
            justify-content: flex-end;
            align-items: flex-start;
        }

        .admin-pill {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            padding: 6px 16px 6px 8px;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            backdrop-filter: blur(4px);
        }

        .admin-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #fff;
            color: var(--orange-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        /* Floating Content Card */
        .content-container {
            padding: 0 36px 40px;
            margin-top: -65px;
        }

        .main-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 12px 32px rgba(154, 52, 18, 0.08);
            padding: 32px;
            border: 1px solid rgba(251, 146, 60, 0.15);
        }

        .tag-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--orange-badge);
            color: #C2410C;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .btn-orange {
            background: var(--orange-gradient);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 14px rgba(234, 88, 12, 0.3);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .btn-orange:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(234, 88, 12, 0.4);
        }

        /* Custom Table */
        .table-orange {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
        }

        .table-orange thead th {
            background: var(--orange-gradient);
            color: #fff;
            font-weight: 600;
            font-size: 13px;
            padding: 14px 16px;
            border: none;
        }

        .table-orange thead th:first-child {
            border-top-left-radius: 12px;
            border-bottom-left-radius: 12px;
        }

        .table-orange thead th:last-child {
            border-top-right-radius: 12px;
            border-bottom-right-radius: 12px;
        }

        .table-orange tbody td {
            padding: 14px 16px;
            font-size: 14px;
            border-bottom: 1px solid #F3F4F6;
            color: #1F2937;
        }

        .table-orange tbody tr:hover td {
            background-color: #FFF7ED;
        }

        @media (max-width: 768px) {
            .app-wrapper { flex-direction: column; }
            .sidebar { width: 100%; padding: 16px; }
            .sidebar-illustration { display: none; }
            .content-container { padding: 0 16px 24px; }
        }
    </style>
</head>
<body>

<div class="app-wrapper">
    <!-- Sidebar Kiri -->
    <aside class="sidebar">
        <div>
            <div class="brand-box">
                <div class="brand-icon-wrap">
                    <i class="bi bi-shop"></i>
                </div>
                <div class="brand-title">Aneka Jajanan<br>629</div>
            </div>

            <!-- BAGIAN INI YANG SUDAH DI-UPDATE -->
            <ul class="nav-menu">
                <li>
                    <a href="{{ route('dashboard') }}" class="nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house-door-fill"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('jajanan.index') }}" class="nav-link-custom {{ request()->routeIs('jajanan.index', 'jajanan.edit') ? 'active' : '' }}">
                        <i class="bi bi-table"></i> Data Entri
                    </a>
                </li>
                <li>
                    <a href="{{ route('jajanan.create') }}" class="nav-link-custom {{ request()->routeIs('jajanan.create') ? 'active' : '' }}">
                        <i class="bi bi-plus-circle-fill"></i> Tambah Menu
                    </a>
                </li>
            </ul>
        </div>

    </aside>

    <!-- Area Konten Kanan -->
    <div class="main-area">
        <div class="top-banner">
            <div class="admin-pill">
                <div class="admin-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>
                <span>Admin 629</span>
            </div>
        </div>

        <div class="content-container">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>