<?php
session_save_path('/tmp');
session_start();

// Proteksi halaman: Jika belum login (session tidak ada), tendang kembali ke login.php
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- CSS Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar / Menu Atas -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">MyApp</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Halo, <?= htmlspecialchars($_SESSION['username']); ?>!</a>
                    </li>
                    <li class="nav-item">
                        <!-- Tombol Logout -->
                        <a class="btn btn-danger btn-sm mt-1 ms-2" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Utama -->
    <div class="container-fluid mt-4">
        <div class="row">

            <!-- Sidebar / Menu Samping (kiri) -->
            <div class="col-md-3 col-lg-2 mb-4">
                <div class="list-group shadow-sm">
                    <a href="#" class="list-group-item list-group-item-action active" aria-current="true">
                        🏠 Dashboard
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">👤 Profil Saya</a>
                    <a href="#" class="list-group-item list-group-item-action">⚙️ Pengaturan</a>
                    <a href="#" class="list-group-item list-group-item-action">✉️ Pesan</a>
                </div>
            </div>

            <!-- Area Data Dashboard (kanan) -->
            <div class="col-md-9 col-lg-10">
                <div class="p-4 bg-white rounded shadow-sm mb-4">
                    <h2>Selamat datang di Dashboard! 👋</h2>
                    <p class="text-muted">Ini adalah halaman utama setelah kamu berhasil login.</p>
                </div>

                <!-- Kartu Informasi (Cards) -->
                <div class="row">
                    <div class="col-sm-6 col-lg-4 mb-3">
                        <div class="card text-white bg-primary shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title">Total Pengguna</h5>
                                <p class="card-text display-6">150</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4 mb-3">
                        <div class="card text-white bg-success shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title">Pendapatan</h5>
                                <p class="card-text display-6">Rp 5M</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4 mb-3">
                        <div class="card text-white bg-warning shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title">Pesan Baru</h5>
                                <p class="card-text display-6">12</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- JS Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>