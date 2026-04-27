<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_SESSION['keranjang'])) {
    
    $nama_pembeli = mysqli_real_escape_string($koneksi, $_POST['nama_pembeli']);
    $metode_pembayaran = mysqli_real_escape_string($koneksi, $_POST['metode_pembayaran'] ?? 'Cash');

    
    $total_bayar = 0;
    foreach ($_SESSION['keranjang'] as $item) {
        $total_bayar += ($item['harga'] * $item['qty']);
    }

    $pajak = $total_bayar * 0.1;
    $grand_total = $total_bayar + $pajak;

    $tanggal = date('Y-m-d H:i:s');
    $id_pegawai = $_SESSION['user_id'];

    
    mysqli_begin_transaction($koneksi);

    try {
        
        $query_transaksi = "INSERT INTO transaksi (tanggal, id_pegawai, nama_pembeli, total_bayar, pajak, metode_pembayaran) VALUES ('$tanggal', $id_pegawai, '$nama_pembeli', $grand_total, $pajak, '$metode_pembayaran')";
        mysqli_query($koneksi, $query_transaksi);
        $id_transaksi = mysqli_insert_id($koneksi);

        
        foreach ($_SESSION['keranjang'] as $id_barang => $item) {
            $qty = $item['qty'];

            
            $query_detail = "INSERT INTO detail_transaksi (id_transaksi, id_barang, qty) VALUES ($id_transaksi, $id_barang, $qty)";
            mysqli_query($koneksi, $query_detail);

            
            $query_stok = "UPDATE barang SET stok = stok - $qty WHERE id = $id_barang";
            mysqli_query($koneksi, $query_stok);
        }

        
        mysqli_commit($koneksi);

        
        $_SESSION['keranjang'] = [];

        
        header("Location: /kasir/struk.php?id=" . $id_transaksi);
        exit();

    } catch (Exception $e) {
        
        mysqli_rollback($koneksi);
        $_SESSION['pesan_error'] = "Terjadi kesalahan saat memproses transaksi.";
        header("Location: /kasir/index.php");
        exit();
    }
} else {
    header("Location: /kasir/index.php");
    exit();
}
?>
