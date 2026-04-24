<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sistem Akademik</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CHART JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- STYLE -->
    <style>
        body {
            background: linear-gradient(135deg, #020617, #0f172a);
            color: #e2e8f0;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar-custom {
            background: rgba(2,6,23,0.9);
            backdrop-filter: blur(10px);
        }

        .card-custom {
            background: rgba(15,23,42,0.8);
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.05);
            transition: 0.3s;
        }

        .card-custom:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        }

        table {
            background: transparent !important;
            color: #e2e8f0 !important;
        }

        thead {
            background: #020617;
            color: #fff;
        }

        tbody tr:hover {
            background: rgba(255,255,255,0.05);
        }

        .btn {
            border-radius: 10px;
            transition: 0.25s;
        }

        .btn:hover {
            transform: scale(1.05);
        }

        .chart-box {
            height: 230px;
        }

        .form-control,
        select.form-control {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.1);
            color: #fff;
        }

        .form-control:focus,
        select.form-control:focus {
            background: rgba(255,255,255,0.1);
            color: #fff;
            border-color: #38bdf8;
            box-shadow: none;
        }

        select.form-control option {
            background: #020617;
            color: #fff;
        }

        ::placeholder {
            color: #94a3b8 !important;
        }

        .form-label {
            color: #cbd5f5;
        }

        .card-custom h4 {
            color: #38bdf8;
        }

        .btn-success {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border: none;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #16a34a, #15803d);
        }

        .fade-in {
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom px-4">
    <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
        🎓 Akademik
    </a>

    <div class="ms-auto d-flex gap-2">
        <a href="{{ route('jurusan.index') }}" class="btn btn-outline-light btn-sm">Jurusan</a>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-light btn-sm">Mahasiswa</a>
        <a href="{{ route('matakuliah.index') }}" class="btn btn-outline-light btn-sm">Matakuliah</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger btn-sm">Logout</button>
        </form>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-4 fade-in">
    @yield('content')
</div>

</body>
</html>