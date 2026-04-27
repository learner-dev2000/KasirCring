<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    
    if ($id == $_SESSION['user_id']) {
        echo "<script>alert('Anda tidak bisa menghapus akun yang sedang Anda gunakan untuk login!'); window.location.href='pegawai.php';</script>";
        exit();
    }
    
    $query = "DELETE FROM pegawai WHERE id = $id";
    mysqli_query($koneksi, $query);
}

header("Location: /pegawai/pegawai.php");
exit();
?>
