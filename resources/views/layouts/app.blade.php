<!DOCTYPE html>
<html lang="en">
<head>
    <title>Parkir Kampus</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body style="background-color: #f5f6fa;">

<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
        <h4 class="mb-4">🚗 Parkir</h4>

        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                <a href="/" class="nav-link text-white">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="#" class="nav-link text-white">Kendaraan</a>
            </li>
            <li class="nav-item mb-2">
                <a href="#" class="nav-link text-white">Transaksi</a>
            </li>
            <li class="nav-item mb-2">
                <a href="#" class="nav-link text-white">Pembayaran</a>
            </li>
        </ul>
    </div>

    <!-- CONTENT -->
    <div class="flex-grow-1">

        <!-- NAVBAR -->
        <nav class="navbar navbar-light bg-white shadow-sm px-4">
            <span class="navbar-brand mb-0 h5">Dashboard</span>
            <span>Admin</span>
        </nav>

        <!-- ISI -->
        <div class="container mt-4">
            @yield('content')
        </div>

    </div>

</div>

</body>
</html>