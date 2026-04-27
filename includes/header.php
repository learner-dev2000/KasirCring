<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KasirCring</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Nunito', sans-serif;
            color: #2d3748;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #ffffff;
            border-right: 1px solid #edf2f7;
        }
        .sidebar-brand {
            font-weight: 800;
            color: #20c997;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar .nav-link {
            color: #718096;
            font-weight: 600;
            padding: 10px 20px;
            margin: 5px 15px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover {
            color: #1aa179;
            background-color: #e8f9f4;
        }
        .sidebar .nav-link.active {
            color: #1aa179;
            background-color: #e8f9f4;
        }
        .sidebar .nav-link i {
            font-size: 1.2rem;
        }
        .sidebar .nav-link.logout-btn:hover {
            color: #e53e3e !important;
            background-color: #fee2e2 !important;
        }
        /* Custom UI Elements for reference styling */
        .btn-primary-custom {
            background-color: #20c997;
            border-color: #20c997;
            color: white;
            font-weight: 600;
            border-radius: 8px;
        }
        .btn-primary-custom:hover {
            background-color: #1aa179;
            border-color: #1aa179;
        }
        .btn-outline-custom {
            color: #20c997;
            border-color: #20c997;
        }
        .btn-outline-custom:hover {
            background-color: #e8f9f4;
            color: #1aa179;
        }
        .text-red {
            color: #20c997 !important;
        }
        .bg-theme, .bg-theme th {
            background-color: #20c997 !important;
            color: white !important;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar py-4">
            <div class="position-sticky">
                <div class="px-4 mb-5">
                    <div class="sidebar-brand">
                        <i class="bi bi-cash-coin"></i> KasirCring
                    </div>
                    <div id="realtime-clock" class="text-muted mt-1 small ms-1" style="font-weight: 600;">--:--:--</div>
                </div>
                <?php $current_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); ?>
                <ul class="nav flex-column mb-auto">
                    <?php if ($_SESSION['jabatan'] == 'Kasir'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($current_path, '/kasir/index.php') !== false ? 'active' : '' ?>" href="/kasir/index.php">
                            <i class="bi bi-grid"></i> Menu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($current_path, '/kasir/tutup_kasir.php') !== false ? 'active' : '' ?>" href="/kasir/tutup_kasir.php">
                            <i class="bi bi-wallet2"></i> Tutup Kasir
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ($_SESSION['jabatan'] == 'Admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($current_path, '/gudang/') !== false ? 'active' : '' ?>" href="/gudang/barang.php">
                            <i class="bi bi-box-seam"></i> Gudang
                        </a>
                    </li>
                    <?php endif; ?>

                    <?php if ($_SESSION['jabatan'] == 'Manajer'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($current_path, '/pegawai/') !== false ? 'active' : '' ?>" href="/pegawai/pegawai.php">
                            <i class="bi bi-people"></i> Pegawai
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($current_path, '/laporan/') !== false ? 'active' : '' ?>" href="/laporan/rekap.php">
                            <i class="bi bi-bar-chart-line"></i> Report
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                
                <hr class="mx-3 mt-5 text-muted">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link text-muted logout-btn" href="/auth/logout.php">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-5 py-4">
