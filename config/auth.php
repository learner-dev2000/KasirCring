<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: /auth/login.php");
    exit();
}

// RBAC Strict Restriction (Folder-based)
$current_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$jabatan = $_SESSION['jabatan'] ?? '';

// Allow logout anywhere
if (strpos($current_path, '/auth/logout.php') !== false) {
    // allowed
} else {
    if ($jabatan == 'Admin' && strpos($current_path, '/gudang/') === false) {
        header("Location: /gudang/barang.php");
        exit();
    } elseif ($jabatan == 'Manajer' && strpos($current_path, '/pegawai/') === false && strpos($current_path, '/laporan/') === false) {
        header("Location: /laporan/rekap.php");
        exit();
    } elseif ($jabatan == 'Kasir' && strpos($current_path, '/kasir/') === false) {
        header("Location: /kasir/index.php");
        exit();
    }
}
?>
