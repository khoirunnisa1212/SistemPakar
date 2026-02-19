<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Sistem Pakar Bantuan Sosial')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --black: #111;
            --dark: #1f2933;
            --gray: #6b7280;
            --light-gray: #f3f4f6;
            --border: #e5e7eb;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg,#f9fafb,#ffffff);
            color: var(--dark);
            min-height: 100vh;
        }

        /* ================= NAVBAR ================= */
        .navbar-custom {
            background: rgba(255,255,255,.96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 18px;
            color: var(--black) !important;
            line-height: 1.2;
        }

        .navbar-brand span {
            font-weight: 400;
            font-size: 12px;
            color: var(--gray);
            letter-spacing: .3px;
        }

        .nav-link {
            color: var(--dark) !important;
            font-weight: 500;
            font-size: 14px;
            margin-left: 14px;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--black);
            transition: .3s;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .btn-accent {
            background: var(--black);
            color: var(--white);
            border-radius: 999px;
            padding: 7px 22px;
            font-size: 13px;
            font-weight: 500;
            border: none;
            transition: .3s;
        }

        .btn-accent:hover {
            background: #000;
            color: #fff;
            transform: translateY(-1px);
        }

        /* ================= CONTENT ================= */
        .content-wrapper {
            margin-top: 110px;
        }

        /* ================= CARD ================= */
        .card {
            border-radius: 20px;
            border: 1px solid var(--border);
            background: var(--white);
            box-shadow: 0 20px 40px rgba(0,0,0,.05);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--border);
            font-weight: 600;
        }

        .card-title {
            font-weight: 600;
            color: var(--black);
        }

        .card p {
            color: var(--gray);
            font-size: 14px;
        }

        /* ================= FORM ================= */
        input,
        select,
        textarea {
            border-radius: 14px !important;
            border: 1px solid var(--border) !important;
            padding: 10px 14px !important;
            font-size: 14px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--black) !important;
            box-shadow: 0 0 0 3px rgba(0,0,0,.05) !important;
        }

        /* ================= TABLE ================= */
        table {
            border-radius: 14px;
            overflow: hidden;
        }

        thead {
            background: var(--light-gray);
        }

        th {
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            color: var(--gray);
        }

        td {
            font-size: 14px;
            vertical-align: middle;
        }

        /* ================= FOOTER ================= */
        footer {
            margin-top: 100px;
            padding: 40px 15px;
            background: var(--black);
            color: #fff;
            text-align: center;
        }

        footer small {
            font-size: 13px;
            opacity: .85;
            line-height: 1.6;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container">

        <a class="navbar-brand" href="{{ route('user.index') }}">
            🧠 Sistem Pakar <span>Bantuan Sosial</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.index') }}">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.form') }}">Penilaian</a>
                </li>

                <li class="nav-item ms-lg-3">
                    @auth
                        <span class="me-3 text-muted small">
                            {{ auth()->user()->name }}
                        </span>
                        <a href="{{ route('home') }}" class="btn btn-accent btn-sm">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-accent btn-sm">
                            Login
                        </a>
                    @endauth
                </li>

            </ul>
        </div>

    </div>
</nav>

<!-- CONTENT -->
<div class="container content-wrapper">
    @yield('content')
</div>

<!-- FOOTER -->
<footer>
    <small>
        © {{ date('Y') }} Sistem Pakar Kelayakan Bantuan Sosial<br>
        Metode Forward Chaining
    </small>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
