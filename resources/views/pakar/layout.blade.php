<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Pakar') | Sistem Pakar BDD</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #263445;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #173b50;
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 25px 20px;
            font-size: 19px;
            font-weight: bold;
            border-bottom: 1px solid #315467;
        }

        .sidebar-brand small {
            display: block;
            margin-top: 6px;
            color: #b8d1dc;
            font-size: 11px;
            font-weight: normal;
        }

        .sidebar-menu {
            padding: 20px 12px;
            flex: 1;
        }

        .menu-label {
            padding: 10px 12px;
            color: #9eb8c5;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-menu a {
            display: block;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 7px;
            color: #dce9ef;
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #087e8b;
            color: white;
        }

        .sidebar-footer {
            padding: 18px;
            border-top: 1px solid #315467;
        }

        .sidebar-footer form button {
            width: 100%;
            padding: 11px;
            border: 1px solid #6b8795;
            border-radius: 7px;
            background: transparent;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .sidebar-footer form button:hover {
            background: #087e8b;
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            padding: 0 30px;
            background: white;
            border-bottom: 1px solid #e5eaf0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h2 {
            font-size: 19px;
            color: #173b50;
        }

        .topbar span {
            color: #64748b;
            font-size: 13px;
        }

        .content {
            padding: 30px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
            }

            .content {
                padding: 18px;
            }

            .topbar {
                padding: 0 18px;
            }
        }

        @media (max-width: 550px) {
            .sidebar {
                width: 65px;
            }

            .sidebar-brand {
                padding: 20px 5px;
                text-align: center;
                font-size: 11px;
            }

            .sidebar-brand small,
            .menu-label,
            .sidebar-menu a span,
            .sidebar-footer form button span {
                display: none;
            }

            .sidebar-menu {
                padding: 15px 6px;
            }

            .sidebar-menu a {
                text-align: center;
                padding: 13px 3px;
                font-size: 11px;
            }

            .sidebar-footer {
                padding: 8px 5px;
            }

            .sidebar-footer form button {
                padding: 10px 2px;
                font-size: 11px;
            }

            .main {
                margin-left: 65px;
            }

            .topbar h2 {
                font-size: 15px;
            }

            .topbar span {
                font-size: 11px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar">
        <div class="sidebar-brand">
            SISTEM PAKAR BDD
            <small>Panel Administrator / Pakar</small>
        </div>

        <nav class="sidebar-menu">
            <div class="menu-label">Menu Utama</div>

            <a href="{{ route('pakar.dashboard') }}"
               class="{{ request()->routeIs('pakar.dashboard') ? 'active' : '' }}">
                <span>▦ &nbsp; Dashboard</span>
            </a>

            <a href="{{ route('pakar.gejala.index') }}"
               class="{{ request()->routeIs('pakar.gejala.*') ? 'active' : '' }}">
                <span>☷ &nbsp; Data Gejala</span>
            </a>

            <a href="{{ route('pakar.konsultasi.index') }}"
               class="{{ request()->routeIs('pakar.konsultasi.*') ? 'active' : '' }}">
                <span>▤ &nbsp; Riwayat Konsultasi</span>
            </a>

            <div class="menu-label">Lainnya</div>

            <a href="{{ url('/') }}">
                <span>⌂ &nbsp; Halaman Utama</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <form action="{{ route('pakar.logout') }}" method="POST">
                @csrf
                <button type="submit">
                    <span>⇥ &nbsp; Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <h2>@yield('title', 'Dashboard Pakar')</h2>

            <span>
                {{ Auth::guard('pakar')->user()->nama_pakar ?? 'Pakar' }}
            </span>
        </header>

        <div class="content">
            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>
