<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
date_default_timezone_set('Asia/Jakarta');
include 'database.php';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --page-bg: #070814;
            --panel-bg: rgba(11, 16, 40, 0.88);
            --panel-border: rgba(255, 255, 255, 0.05);
            --text-primary: #f3f4f6;
            --text-secondary: rgba(255, 255, 255, 0.72);
            --accent-primary: #6d5dfc;
            --accent-success: #22c55e;
            --accent-warning: #f59e0b;
            --accent-danger: #ec4899;
            --accent-info: #38bdf8;
        }
        body {
            background: radial-gradient(circle at top left, rgba(109, 93, 252, 0.18), transparent 20%),
                        radial-gradient(circle at bottom right, rgba(56, 189, 248, 0.14), transparent 20%),
                        linear-gradient(180deg, #050511 0%, #090b1f 100%);
            color: var(--text-primary);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }
        .glass-card {
            background: var(--panel-bg);
            backdrop-filter: blur(16px);
            border: 1px solid var(--panel-border);
            border-radius: 22px;
            box-shadow: 0 25px 55px rgba(0, 0, 0, 0.4);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .glass-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 35px 70px rgba(0, 0, 0, 0.45);
        }
        .alert-theme {
            background: rgba(10, 16, 38, 0.95);
            border-color: rgba(109, 93, 252, 0.35);
            color: var(--text-primary);
        }
        .alert-theme .alert-heading,
        .alert-theme p {
            color: var(--text-primary);
        }
        .alert-theme a.btn-theme {
            color: #fff;
            background: linear-gradient(135deg, #6d5dfc, #38bdf8);
            border: none;
            box-shadow: 0 18px 30px rgba(109, 93, 252, 0.25);
        }
        .alert-theme a.btn-theme:hover {
            background: linear-gradient(135deg, #5b4dda, #2ea9df);
            color: #fff;
        }
        .navbar-custom {
            background: rgba(8, 13, 34, 0.9);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.35);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .navbar-brand,
        .navbar-nav .nav-link {
            color: var(--text-primary) !important;
        }
        .navbar-nav .nav-link {
            border: 1px solid rgba(255,255,255,0.08);
            background: rgba(255,255,255,0.05);
        }
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            background: rgba(109, 93, 252, 0.18);
            border-color: rgba(109, 93, 252, 0.4);
            color: #fff !important;
        }
        .text-muted {
            color: rgba(255, 255, 255, 0.7) !important;
        }
        .btn-outline-primary,
        .btn-outline-info,
        .btn-outline-danger {
            color: var(--text-primary);
            border-color: rgba(255,255,255,0.18);
            background: rgba(255,255,255,0.04);
        }
        .btn-outline-primary:hover,
        .btn-outline-info:hover,
        .btn-outline-danger:hover {
            color: #fff;
            background: rgba(109, 93, 252, 0.18);
            border-color: rgba(109, 93, 252, 0.45);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-5">
        <div class="container-fluid px-4">
            <span class="navbar-brand fw-bold">
                <i class="fas fa-cash-register me-2"></i>Kasir
            </span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav gap-2">
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light rounded-pill px-3" href="dashboard.php">
                            <i class="fa-solid fa-house"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light rounded-pill px-3" href="pembeli/pembeli.php">
                            <i class="fa-solid fa-bag-shopping"></i> Beli
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light rounded-pill px-3" href="laporan/laporan.php">
                            <i class="fas fa-file-alt me-2"></i>Laporan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light rounded-pill px-3" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5 px-3">
        <div class="text-center mb-4">
            <div class="glass-card p-4">
                <i class="fas fa-cash-register fa-3x mb-3" style="color: #6d5dfc"></i>
                <h1 class="display-4 fw-bold mb-2">Selamat Datang</h1>
                <h3 class="fw-bold"><?php echo htmlspecialchars($_SESSION['login']); ?></h3>
                <small class="text-muted fw-bold"><?= date('d M Y - H:i') ?></small>
            </div>
        </div>

        <div class="row justify-content-center mb-4">
            <div class="col-md-8">
                <div class="alert alert-theme rounded-4 border border-white border-1 shadow-sm" role="alert">
                    <h4 class="alert-heading">Arahkan ke Pembelian</h4>
                    <p class="mb-2">Silakan lanjut ke halaman <strong>Beli</strong> untuk memilih barang dan melakukan transaksi.</p>
                    <a href="pembeli/pembeli.php" class="btn btn-theme">Buka Halaman Pembeli</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>