<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/koneksi.php';

$id_pegawai = $_SESSION['user_id'];
$nama_kasir = $_SESSION['username'];
$hari_ini = date('Y-m-d');


$query_total = "SELECT SUM(total_bayar) as total_pendapatan, SUM(pajak) as total_pajak 
                FROM transaksi 
                WHERE id_pegawai = $id_pegawai AND DATE(tanggal) = '$hari_ini'";
$result_total = mysqli_query($koneksi, $query_total);
$row_total = mysqli_fetch_assoc($result_total);
$total_pendapatan = $row_total['total_pendapatan'] ?? 0;
$total_pajak = $row_total['total_pajak'] ?? 0;
$subtotal = $total_pendapatan - $total_pajak;


$query_transaksi = "SELECT * FROM transaksi 
                    WHERE id_pegawai = $id_pegawai AND DATE(tanggal) = '$hari_ini' 
                    ORDER BY id DESC";
$result_transaksi = mysqli_query($koneksi, $query_transaksi);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #print-area, #print-area * {
            visibility: visible;
        }
        #print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .no-print {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <h3 class="fw-bold mb-0">Tutup Kasir (Shift)</h3>
    <button onclick="window.print()" class="btn btn-primary-custom rounded-pill px-4">
        <i class="bi bi-printer"></i> Cetak Laporan Shift
    </button>
</div>

<div id="print-area">
    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-body p-4 text-center">
            <h4 class="fw-bold mb-1">LAPORAN SHIFT KASIR</h4>
            <p class="text-muted mb-4">Tanggal: <?= date('d M Y') ?> | Kasir: <?= htmlspecialchars($nama_kasir) ?></p>
            
            <div class="row g-3 justify-content-center">
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-4">
                        <div class="text-muted small fw-bold mb-1">Total Transaksi</div>
                        <div class="fs-4 fw-bold"><?= mysqli_num_rows($result_transaksi) ?></div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded-4">
                        <div class="text-muted small fw-bold mb-1">Total Pendapatan</div>
                        <div class="fs-4 fw-bold text-red">Rp<?= number_format($total_pendapatan, 0, ',', '.') ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Riwayat Transaksi Hari Ini</h5>
            
            <div class="table-responsive">
                <table class="table table-hover table-borderless align-middle">
                    <thead class="bg-theme text-white rounded-3">
                        <tr>
                            <th class="py-3 px-3 rounded-start">Waktu</th>
                            <th class="py-3">No. Trx</th>
                            <th class="py-3">Pelanggan</th>
                            <th class="py-3">Metode</th>
                            <th class="py-3 text-end rounded-end px-3">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result_transaksi)): ?>
                        <tr class="border-bottom">
                            <td class="px-3"><?= date('H:i', strtotime($row['tanggal'])) ?></td>
                            <td class="text-muted fw-bold">#<?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nama_pembeli']) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= $row['metode_pembayaran'] ?></span></td>
                            <td class="text-end fw-bold px-3">Rp<?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <?php if(mysqli_num_rows($result_transaksi) == 0): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                Belum ada transaksi di shift ini.
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
