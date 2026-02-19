<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin - Sistem Pakar Bansos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f9fafb;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 270px;
            background: #111;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            color: #fff;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(0,0,0,.08);
        }

        .sidebar-header {
            padding: 28px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }

        .sidebar-header h4 {
            font-weight: 700;
            margin-bottom: 4px;
        }

        .sidebar-header small {
            font-size: 12px;
            color: #9ca3af;
        }

        .sidebar-menu {
            padding: 20px 12px;
            flex: 1;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #e5e7eb;
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 14px;
            font-size: 14px;
            margin-bottom: 6px;
            transition: .25s;
        }

        .sidebar-menu a:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
        }

        .sidebar-menu a.active {
            background: #fff;
            color: #111;
            font-weight: 600;
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid rgba(255,255,255,.1);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 12px 16px;
            border-radius: 14px;
            background: rgba(255,255,255,.08);
            color: #fff;
            border: none;
            font-size: 14px;
            transition: .25s;
        }

        .logout-btn:hover {
            background: #ef4444;
        }

        /* ===== CONTENT ===== */
        .content {
            margin-left: 270px;
            padding: 32px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">

    <!-- HEADER -->
    <div class="sidebar-header">
        <h4>🧠 Admin</h4>
        <small>Sistem Pakar Bansos</small>
    </div>

    <!-- MENU -->
    <div class="sidebar-menu">
        <a href="{{ route('admin.dashboard') }}">
            📊 Dashboard
        </a>

        <a href="{{ route('admin.kondisi.index') }}">
            📋 Kondisi Sosial (K)
        </a>

        <a href="{{ route('admin.kategori.index') }}">
            🗂️ Kategori Kelayakan (A)
        </a>

        <a href="{{ route('admin.rule.index') }}">
            🔗 Rule Forward Chaining
        </a>

        <a href="{{ route('admin.pemohon.index') }}">
            📁 Data Pemohon
        </a>
    </div>

    <!-- FOOTER -->
    <div class="sidebar-footer">
        <a href="/logout"
           class="logout-btn"
           onclick="event.preventDefault();document.getElementById('logout-form').submit();">
            🚪 Logout
        </a>

        <form id="logout-form" action="/logout" method="POST">
            @csrf
        </form>
    </div>

</div>

<div class="content">
    @yield('content')
</div>

</body>
</html>
