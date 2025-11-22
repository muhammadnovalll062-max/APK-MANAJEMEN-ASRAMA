<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Asrama</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f4f6f9;
        }
        .card-custom {
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .navbar-custom {
            background: #2d6cdf;
        }
        .navbar-custom a {
            color: white !important;
            font-weight: 600;
        }
        .table thead {
            background:#2d6cdf;
            color:white;
        }
        .btn-main {
            background:#2d6cdf;
            color:white;
        }
        .btn-main:hover {
            background:#1f4ea8;
            color:white;
        }
        body {
            background: #0a0a0f; /* Sangat gelap */
            color: #e5e7eb;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Neon glow */
        .neon {
            color: #8b5cf6; /* Purple neon */
            text-shadow: 0 0 12px #8b5cf6cc;
        }

        /* Glassmorphism panel */
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 16px;
        }

        /* Neon border */
        .neon-border {
            border: 1px solid #8b5cf644;
            box-shadow: 0 0 12px #8b5cf633;
        }

        /* Button futuristik */
        .btn-neon {
            background: linear-gradient(to right, #4f46e5, #9333ea);
            color: white;
            border-radius: 10px;
            padding: 10px 16px;
            transition: 0.2s ease;
        }

        .btn-neon:hover {
            box-shadow: 0 0 16px #9333ea99;
            transform: translateY(-2px);
        }
        /* ===== DARK MODE TABLE STYLE ===== */
        .table-dark-mode {
            background-color: #1a1a1f;      /* warna tabel */
            color: #e5e5e5;                /* teks */
            border-radius: 12px;
            overflow: hidden;
        }

        .table-dark-mode thead {
            background-color: #2a2a32;     /* header tabel */
            color: #cdb4ff;                /* warna ungu lembut */
            font-weight: 600;
        }

        .table-dark-mode tbody tr {
            background-color: #1f1f26;
            border-bottom: 1px solid #333;
        }

        .table-dark-mode tbody tr:hover {
            background-color: #292933;     /* warna hover */
            transition: 0.2s ease;
        }

        .table-dark-mode td,
        .table-dark-mode th {
            padding: 16px;
            vertical-align: middle;
        }

        .table-dark-mode .badge-role {
            background-color: #6d28d9;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 14px;
        }

        .table-dark-mode .btn-warning {
            background-color: #fbbf24;
            border: none;
            color: #1a1a1a;
        }

        .table-dark-mode .btn-danger {
            background-color: #ef4444;
            border: none;
        }

        .table-dark-mode .btn-warning:hover {
            background-color: #f59e0b;
        }

        .table-dark-mode .btn-danger:hover {
            background-color: #dc2626;
        }
        .role-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
            color: white;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6); /* biru → ungu */
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        }
        .table-dark-clean th {
            padding: 14px;
            font-weight: 600;
            color: #cbd5e1;
            background: rgba(255,255,255,0.03);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .table-dark-clean td {
            padding: 16px;
            color: #e2e8f0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .table-dark-clean tr:hover td {
            background: rgba(255,255,255,0.05);
        }
        .sidebar a {
            display: block;
            padding: 14px 22px;
            color: #c4b5fd;
            font-size: 17px;
            border-radius: 8px;
            transition: 0.25s ease;
        }

        .sidebar a:hover {
            background: rgba(139, 92, 246, 0.15);
            color: white;
        }

        .sidebar .active {
            background: linear-gradient(135deg, #6d28d9, #4f46e5);
            color: white !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.4);
        }


    </style>
</head>
<body>

    <div class="sidebar glass neon-border" style="width: 250px; height: 100vh; padding: 20px; position: fixed;">
        <h2 class="neon" style="margin-bottom: 20px;">ASRAMA</h2>

        <ul style="list-style: none; padding: 0;">
            <li><a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a></li>
            <li><a href="/penghuni" class="{{ request()->is('penghuni*') ? 'active' : '' }}">Penghuni</a></li>
            <li><a href="/kamar" class="{{ request()->is('kamar*') ? 'active' : '' }}">Kamar</a></li>
        </ul>
    </div>

    <div style="margin-left: 270px; padding: 30px;">
        @yield('content')
    </div>

</body>
</html>
