<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/koneksi.php';


$query_harian = "SELECT COUNT(id) as total_trx, SUM(total_bayar) as omset FROM transaksi WHERE DATE(tanggal) = CURDATE()";
$result_harian = mysqli_query($koneksi, $query_harian);
$data_harian = mysqli_fetch_assoc($result_harian);


$query_mingguan = "SELECT COUNT(id) as total_trx, SUM(total_bayar) as omset FROM transaksi WHERE YEARWEEK(tanggal, 1) = YEARWEEK(CURDATE(), 1)";
$result_mingguan = mysqli_query($koneksi, $query_mingguan);
$data_mingguan = mysqli_fetch_assoc($result_mingguan);


$query_bulanan = "SELECT COUNT(id) as total_trx, SUM(total_bayar) as omset FROM transaksi WHERE YEAR(tanggal) = YEAR(CURDATE()) AND MONTH(tanggal) = MONTH(CURDATE())";
$result_bulanan = mysqli_query($koneksi, $query_bulanan);
$data_bulanan = mysqli_fetch_assoc($result_bulanan);


$query_detail = "
    SELECT t.id, t.tanggal, t.nama_pembeli, t.total_bayar, t.metode_pembayaran, 
           p.nama_lengkap as nama_kasir,
           GROUP_CONCAT(CONCAT(b.nama_barang, ' (', dt.qty, ')') SEPARATOR '<br>') as detail_barang
    FROM transaksi t
    LEFT JOIN detail_transaksi dt ON t.id = dt.id_transaksi
    LEFT JOIN barang b ON dt.id_barang = b.id
    LEFT JOIN pegawai p ON t.id_pegawai = p.id
    GROUP BY t.id
    ORDER BY t.tanggal DESC
";
$result_detail = mysqli_query($koneksi, $query_detail);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Laporan Penjualan</h2>
</div>

<div class="row g-4 mb-4">
    
    <div class="col-md-4">
        <div class="card shadow-sm h-100 border-0 border-top border-primary border-4">
            <div class="card-body text-center">
                <h5 class="card-title text-muted mb-3">Harian (Hari Ini)</h5>
                <p class="small text-muted mb-2"><?= date('d F Y') ?></p>
                <h3 class="text-success fw-bold mb-3">Rp <?= number_format($data_harian['omset'] ?? 0, 0, ',', '.') ?></h3>
                <p class="mb-0">Total: <strong><?= $data_harian['total_trx'] ?? 0 ?></strong> Transaksi</p>
            </div>
        </div>
    </div>

    
    <div class="col-md-4">
        <div class="card shadow-sm h-100 border-0 border-top border-warning border-4">
            <div class="card-body text-center">
                <h5 class="card-title text-muted mb-3">Mingguan (Pekan Ini)</h5>
                <p class="small text-muted mb-2">Pekan ke-<?= date('W') ?></p>
                <h3 class="text-success fw-bold mb-3">Rp <?= number_format($data_mingguan['omset'] ?? 0, 0, ',', '.') ?></h3>
                <p class="mb-0">Total: <strong><?= $data_mingguan['total_trx'] ?? 0 ?></strong> Transaksi</p>
            </div>
        </div>
    </div>

    
    <div class="col-md-4">
        <div class="card shadow-sm h-100 border-0 border-top border-info border-4">
            <div class="card-body text-center">
                <h5 class="card-title text-muted mb-3">Bulanan (Bulan Ini)</h5>
                <p class="small text-muted mb-2"><?= date('F Y') ?></p>
                <h3 class="text-success fw-bold mb-3">Rp <?= number_format($data_bulanan['omset'] ?? 0, 0, ',', '.') ?></h3>
                <p class="mb-0">Total: <strong><?= $data_bulanan['total_trx'] ?? 0 ?></strong> Transaksi</p>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="card-title mb-0">Riwayat Detail Transaksi</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-bordered mb-0">
                <thead class="bg-theme text-white">
                    <tr style="letter-spacing: 0.5px;">
                        <th class="px-3 text-center" style="width: 50px;">ID</th>
                        <th>Kasir</th>
                        <th style="width: 150px;">Waktu Transaksi</th>
                        <th style="width: 200px;">Nama Pembeli</th>
                        <th style="width: 100px;">Metode</th>
                        <th>Barang yang Dibeli (Qty)</th>
                        <th class="px-3 text-end" style="width: 150px;">Total Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result_detail)): ?>
                    <tr>
                        <td class="px-3 text-center align-middle">TRX-<?= $row['id'] ?></td>
                        <td class="align-middle"><?= htmlspecialchars($row['nama_kasir'] ?? 'Tidak Diketahui') ?></td>
                        <td class="align-middle"><?= date('d/m/Y H:i', strtotime($row['tanggal'])) ?></td>
                        <td class="align-middle fw-semibold"><?= htmlspecialchars($row['nama_pembeli']) ?></td>
                        <td class="align-middle"><span class="badge bg-light text-dark border"><?= htmlspecialchars($row['metode_pembayaran'] ?? 'Cash') ?></span></td>
                        <td class="align-middle"><?= $row['detail_barang'] ?></td>
                        <td class="px-3 text-end align-middle text-success fw-bold">Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if(mysqli_num_rows($result_detail) == 0): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data transaksi.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
