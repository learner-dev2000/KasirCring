<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/koneksi.php';

$query = "SELECT * FROM barang ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Daftar Barang</h3>
    <a href="/gudang/tambah_barang.php" class="btn btn-primary-custom rounded-pill px-4"><i class="bi bi-plus"></i> Tambah Barang Baru</a>
</div>

<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped table-borderless align-middle mb-0">
                <thead class="bg-theme text-white">
                    <tr style="letter-spacing: 0.5px;">
                        <th class="px-4 py-3" style="width: 80px;">ID</th>
                        <th class="py-3" style="width: 80px;">Gambar</th>
                        <th class="py-3">Nama Barang</th>
                        <th class="py-3">Harga</th>
                        <th class="py-3">Stok</th>
                        <th class="px-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td class="px-4 text-muted fw-bold">#<?= $row['id'] ?></td>
                        <td>
                            <div class="bg-light rounded-3 d-flex justify-content-center align-items-center overflow-hidden" style="width: 50px; height: 50px;">
                                <?php if(!empty($row['gambar']) && file_exists(__DIR__ . '/../uploads/' . $row['gambar'])): ?>
                                    <img src="/uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="img" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <i class="bi bi-image text-secondary opacity-50"></i>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="fw-semibold text-dark"><?= htmlspecialchars($row['nama_barang']) ?></td>
                        <td>
    <?php 
    $harga_asli = $row['harga'];
    if ($row['diskon_nominal'] > 0) {
        $harga_final = $harga_asli - $row['diskon_nominal'];
        echo '<span class="text-muted text-decoration-line-through small d-block">Rp '.number_format($harga_asli, 0, ',', '.').'</span>';
        echo '<span class="text-success fw-bold">Rp '.number_format($harga_final, 0, ',', '.').'</span>';
    } elseif ($row['diskon_persen'] > 0) {
        $harga_final = $harga_asli - ($harga_asli * ($row['diskon_persen'] / 100));
        echo '<span class="text-muted text-decoration-line-through small d-block">Rp '.number_format($harga_asli, 0, ',', '.').'</span>';
        echo '<span class="text-success fw-bold">Rp '.number_format($harga_final, 0, ',', '.').'</span>';
    } else {
        echo '<span class="text-success fw-bold">Rp '.number_format($harga_asli, 0, ',', '.').'</span>';
    }
    ?>
</td>
                        <td><span class="badge bg-light text-dark border"><?= $row['stok'] ?> Pcs</span></td>
                        <td class="px-4 text-end">
                            <a href="/gudang/edit_barang.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-light rounded-pill px-3 me-1"><i class="bi bi-pencil"></i></a>
                            <a href="/gudang/hapus_barang.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini secara permanen?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if(mysqli_num_rows($result) == 0): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-box-seam" style="font-size: 3rem;"></i>
                            <p class="mt-2 mb-0">Tidak ada data barang.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
