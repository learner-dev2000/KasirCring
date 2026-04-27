<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: /kasir/index.php");
    exit();
}

$id_transaksi = (int) $_GET['id'];


$query_transaksi = "SELECT * FROM transaksi WHERE id = $id_transaksi";
$result_transaksi = mysqli_query($koneksi, $query_transaksi);

if (mysqli_num_rows($result_transaksi) == 0) {
    echo "Transaksi tidak ditemukan.";
    exit();
}
$transaksi = mysqli_fetch_assoc($result_transaksi);


$query_detail = "
    SELECT dt.qty, b.nama_barang, b.harga 
    FROM detail_transaksi dt 
    JOIN barang b ON dt.id_barang = b.id 
    WHERE dt.id_transaksi = $id_transaksi
";
$result_detail = mysqli_query($koneksi, $query_detail);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran - KasirCring</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .struk-container {
            max-width: 400px;
            margin: 40px auto;
            padding: 20px;
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-family: monospace;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .struk-header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }
        .struk-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        .struk-total {
            border-top: 1px dashed #000;
            padding-top: 10px;
            margin-top: 10px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
        }
        .struk-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9em;
            color: #555;
        }
        @media print {
            .no-print {
                display: none;
            }
            .struk-container {
                box-shadow: none;
                border: none;
                margin: 0 auto;
            }
        }
    </style>
</head>
<body style="background-color: #f0f0f0;">
    <div class="struk-container">
        <div class="struk-header">
            <h2 style="margin:0; font-family: sans-serif;">Toko ATK : Sumber Cuan</h2>
            <p style="margin:5px 0 0 0;">Struk Pembayaran</p>
            <p style="margin:5px 0 0 0; font-size: 0.9em;">Tanggal: <?= date('d/m/Y H:i', strtotime($transaksi['tanggal'])) ?></p>
            <p style="margin:5px 0 0 0; font-size: 0.9em;">No. Transaksi: TRX-<?= str_pad($transaksi['id'], 5, '0', STR_PAD_LEFT) ?></p>
            <p style="margin:5px 0 0 0; font-size: 0.9em;">Pembeli: <?= htmlspecialchars($transaksi['nama_pembeli']) ?></p>
            <p style="margin:5px 0 0 0; font-size: 0.9em;">Metode: <?= htmlspecialchars($transaksi['metode_pembayaran']) ?></p>
        </div>

        <div class="struk-body">
            <?php while($row = mysqli_fetch_assoc($result_detail)): 
                $subtotal = $row['qty'] * $row['harga'];
            ?>
            <div style="margin-bottom: 10px;">
                <div><?= htmlspecialchars($row['nama_barang']) ?></div>
                <div class="struk-item">
                    <span><?= $row['qty'] ?> x Rp <?= number_format($row['harga'], 0, ',', '.') ?></span>
                    <span>Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <div class="struk-total" style="display: block; text-align: right;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 3px; font-weight: normal; font-size: 0.9em;">
                <span>Subtotal:</span>
                <span>Rp <?= number_format($transaksi['total_bayar'] - $transaksi['pajak'], 0, ',', '.') ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 3px; font-weight: normal; font-size: 0.9em;">
                <span>Tax (10%):</span>
                <span>Rp <?= number_format($transaksi['pajak'], 0, ',', '.') ?></span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-top: 5px; border-top: 1px dashed #000; padding-top: 5px;">
                <span>TOTAL:</span>
                <span>Rp <?= number_format($transaksi['total_bayar'], 0, ',', '.') ?></span>
            </div>
        </div>

        <div class="struk-footer">
            <p>Terima kasih atas kunjungan Anda!</p>
            <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</p>
        </div>
    </div>

    <div class="text-center no-print" style="margin-top: 20px;">
        <button onclick="window.print()" class="btn btn-primary" style="background-color: #20c997; border-color: #20c997;">Cetak Struk</button>
        <a href="index.php" class="btn btn-secondary" style="margin-left: 10px;">Kembali ke Kasir</a>
    </div>
</body>
</html>
