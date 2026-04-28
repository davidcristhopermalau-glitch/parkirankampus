<!DOCTYPE html>
<html lang="en">
<head>
    <title>Parkir Kampus</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f1f3f6;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #1e3c72, #2a5298);
        }

        .sidebar h4 {
            font-weight: bold;
        }

        .sidebar .nav-link {
            color: #ddd;
            border-radius: 8px;
            padding: 10px;
            transition: 0.3s;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.2);
            color: white;
        }

        .sidebar .active {
            background-color: rgba(255,255,255,0.3);
            color: white;
        }

        /* NAVBAR */
        .navbar {
            border-radius: 0 0 15px 15px;
        }

        /* CARD UMUM */
        .card {
            border-radius: 12px;
        }
    </style>
</head>

<body>

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="sidebar text-white p-3">
        <h4 class="mb-4 text-center">🚗 Parkir</h4>

        <ul class="nav flex-column">

            <li class="nav-item mb-2">
                <a href="/" class="nav-link active">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="#" class="nav-link">
                    <i class="bi bi-car-front"></i> Kendaraan
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="#" class="nav-link">
                    <i class="bi bi-receipt"></i> Transaksi
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="#" class="nav-link">
                    <i class="bi bi-cash-stack"></i> Pembayaran
                </a>
            </li>

        </ul>
    </div>

    <!-- CONTENT -->
    <div class="flex-grow-1">

        <!-- NAVBAR -->
        <nav class="navbar navbar-light bg-white shadow-sm px-4">
            <span class="navbar-brand fw-bold">Dashboard</span>

            <div>
                <i class="bi bi-person-circle"></i> Admin
            </div>
        </nav>

        <!-- ISI -->
        <div class="container mt-4">
            @yield('content')
        </div>

    </div>

</div>

</body>
</html>