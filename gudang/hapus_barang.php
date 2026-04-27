<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    
    
    $query = "DELETE FROM barang WHERE id = $id";
    mysqli_query($koneksi, $query);
}

header("Location: /gudang/barang.php");
exit();
?>
