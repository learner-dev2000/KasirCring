<?php
session_start();
require __DIR__ . '/../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_barang = (int) $_POST['id_barang'];
    $nama_barang = $_POST['nama_barang'];
    $harga = (int) $_POST['harga'];
    $qty = (int) $_POST['qty'];

    if ($qty <= 0) {
        header("Location: /kasir/index.php");
        exit();
    }

    
    $query = "SELECT stok FROM barang WHERE id = $id_barang";
    $result = mysqli_query($koneksi, $query);
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $stok_tersedia = $row['stok'];

        
        $qty_keranjang = isset($_SESSION['keranjang'][$id_barang]) ? $_SESSION['keranjang'][$id_barang]['qty'] : 0;
        
        if (($qty_keranjang + $qty) > $stok_tersedia) {
            $_SESSION['pesan_error'] = "Stok tidak mencukupi! Stok tersedia: $stok_tersedia.";
        } else {
            
            if (isset($_SESSION['keranjang'][$id_barang])) {
                $_SESSION['keranjang'][$id_barang]['qty'] += $qty;
            } else {
                $_SESSION['keranjang'][$id_barang] = [
                    'nama_barang' => $nama_barang,
                    'harga' => $harga,
                    'qty' => $qty
                ];
            }
        }
    }
}

header("Location: /kasir/index.php");
exit();
?>
