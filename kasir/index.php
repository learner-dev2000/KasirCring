<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/koneksi.php';


if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}


$query_barang = "SELECT * FROM barang ORDER BY nama_barang ASC";
$result_barang = mysqli_query($koneksi, $query_barang);
?>
<?php include __DIR__ . '/../includes/header.php'; ?>


<?php if (isset($_SESSION['login_sukses'])): ?>
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1050;">
        <div class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi bi-check-circle me-2"></i> Selamat bekerja!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['login_sukses']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['pesan_error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle me-2"></i> <?= $_SESSION['pesan_error'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['pesan_error']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['pesan_sukses'])): ?>
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-check-circle me-2"></i> <?= $_SESSION['pesan_sukses'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['pesan_sukses']); ?>
<?php endif; ?>

<div class="row g-4">
    
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0">Menu</h3>
        </div>
        
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
            <?php while($row = mysqli_fetch_assoc($result_barang)): ?>
            <div class="col">
                <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                    
                    <div class="bg-light d-flex align-items-center justify-content-center overflow-hidden" style="height: 180px;">
                        <?php if (!empty($row['gambar']) && file_exists(__DIR__ . '/../uploads/' . $row['gambar'])): ?>
                            <img src="/uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_barang']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <i class="bi bi-image text-secondary opacity-25" style="font-size: 4rem;"></i>
                        <?php endif; ?>
                    </div>
                    <div class="card-body d-flex flex-column text-center">
                        <h6 class="card-title fw-bold text-truncate" title="<?= htmlspecialchars($row['nama_barang']) ?>">
                            <?= htmlspecialchars($row['nama_barang']) ?>
                        </h6>
                        
                        <?php 
                            $harga_asli = $row['harga'];
                            $harga_final = $harga_asli;
                            $ada_diskon = false;
                            
                            if ($row['diskon_nominal'] > 0) {
                                $harga_final = $harga_asli - $row['diskon_nominal'];
                                $ada_diskon = true;
                            } elseif ($row['diskon_persen'] > 0) {
                                $harga_final = $harga_asli - ($harga_asli * ($row['diskon_persen'] / 100));
                                $ada_diskon = true;
                            }
                        ?>

                        <?php if ($ada_diskon): ?>
                            <div class="mb-3">
                                <span class="text-muted text-decoration-line-through small d-block">Rp<?= number_format($harga_asli, 0, ',', '.') ?></span>
                                <span class="text-red fw-bold fs-5">Rp<?= number_format($harga_final, 0, ',', '.') ?></span>
                            </div>
                        <?php else: ?>
                            <h5 class="text-red fw-bold mb-3">Rp<?= number_format($harga_asli, 0, ',', '.') ?></h5>
                        <?php endif; ?>
                        
                        <div class="mt-auto">
                            <form action="/kasir/keranjang.php" method="POST" class="d-flex flex-column gap-2">
                                <input type="hidden" name="id_barang" value="<?= $row['id'] ?>">
                                <input type="hidden" name="nama_barang" value="<?= htmlspecialchars($row['nama_barang']) ?>">
                                <input type="hidden" name="harga" value="<?= $harga_final ?>">
                                
                                <?php if ($row['stok'] > 0): ?>
                                    <div class="d-flex justify-content-center align-items-center gap-2 mb-2">
                                        <div class="input-group input-group-sm" style="width: 100px;">
                                            <input type="number" name="qty" value="0" min="0" max="<?= $row['stok'] ?>" class="form-control text-center rounded-3 bg-light border-0" required>
                                        </div>
                                    </div>
                                    <div class="text-muted small fw-bold mb-2">Sisa: <?= $row['stok'] ?> Pcs</div>
                                    <button type="submit" class="btn btn-primary-custom w-100 rounded-pill py-2">
                                        <i class="bi bi-plus"></i> Tambahkan ke Keranjang
                                    </button>
                                <?php else: ?>
                                    <div class="text-muted fw-bold mb-2">Stok Habis</div>
                                    <button type="button" class="btn btn-secondary w-100 rounded-pill py-2" disabled>
                                        Out of Stock
                                    </button>
                                <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex flex-column p-4">
                <h3 class="fw-bold mb-4">Keranjang</h3>
                
                <?php if (empty($_SESSION['keranjang'])): ?>
                    <div class="text-center text-muted my-auto py-5">
                        <i class="bi bi-cart3" style="font-size: 3rem;"></i>
                        <p class="mt-3 mb-0">Keranjang masih kosong.</p>
                    </div>
                <?php else: ?>
                    <div class="flex-grow-1 overflow-auto pe-2" style="max-height: 50vh;">
                        <?php 
                        $total_belanja = 0;
                        foreach($_SESSION['keranjang'] as $id_barang => $item): 
                            $subtotal = $item['harga'] * $item['qty'];
                            $total_belanja += $subtotal;
                        ?>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <h6 class="mb-1 fw-bold"><?= htmlspecialchars($item['nama_barang']) ?></h6>
                                <div class="text-red fw-bold mb-1">Rp<?= number_format($item['harga'], 0, ',', '.') ?></div>
                                <div class="text-muted small"><?= $item['qty'] ?>x</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold mb-2">Rp<?= number_format($subtotal, 0, ',', '.') ?></div>
                                <a href="/kasir/hapus_keranjang.php?id=<?= $id_barang ?>" class="text-danger small text-decoration-none bg-light px-2 py-1 rounded-3">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="mt-4 pt-3">
                        <?php $pajak = $total_belanja * 0.1; $grand_total = $total_belanja + $pajak; ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Subtotal</span>
                            <span class="fw-bold small">Rp<?= number_format($total_belanja, 0, ',', '.') ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Tax (10%)</span>
                            <span class="fw-bold small">Rp<?= number_format($pajak, 0, ',', '.') ?></span>
                        </div>
                        
                        <hr class="border-secondary border-dashed my-3">
                        
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fs-5 fw-bold">Total</span>
                            <span class="fs-4 fw-bold text-red">Rp<?= number_format($grand_total, 0, ',', '.') ?></span>
                        </div>
                        
                        <form action="/kasir/checkout.php" method="POST">
                            <input type="hidden" name="pajak" value="<?= $pajak ?>">
                            <div class="mb-3">
                                <label class="form-label small text-muted fw-bold">Metode Pembayaran</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check d-flex align-items-center gap-2">
                                        <input class="form-check-input" style="width: 1.2rem; height: 1.2rem;" type="radio" name="metode_pembayaran" id="methodCash" value="Cash" checked>
                                        <label class="form-check-label fs-6 fw-semibold" for="methodCash" style="cursor: pointer;"><i class="bi bi-cash text-success"></i> Cash</label>
                                    </div>
                                    <div class="form-check d-flex align-items-center gap-2">
                                        <input class="form-check-input" style="width: 1.2rem; height: 1.2rem;" type="radio" name="metode_pembayaran" id="methodQRIS" value="QRIS">
                                        <label class="form-check-label fs-6 fw-semibold" for="methodQRIS" style="cursor: pointer;"><i class="bi bi-qr-code text-success"></i> QRIS</label>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="nama_pembeli" class="form-label small text-muted fw-bold">Nama Pembeli</label>
                                <input type="text" class="form-control rounded-3 bg-light border-0 p-3" id="nama_pembeli" name="nama_pembeli" placeholder="Masukkan nama pembeli..." required>
                            </div>
                            <button type="submit" class="btn btn-primary-custom w-100 rounded-pill py-3 fs-6">Selesaikan Pesanan</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
