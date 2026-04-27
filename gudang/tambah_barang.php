<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga = (int) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    $gambar_nama = null;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['gambar']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../uploads/' . $new_filename)) {
                $gambar_nama = $new_filename;
            }
        }
    }

    $diskon_nominal = (isset($_POST['diskon_nominal']) && $_POST['diskon_nominal'] !== '') ? (float) $_POST['diskon_nominal'] : 0;
    $diskon_persen = (isset($_POST['diskon_persen']) && $_POST['diskon_persen'] !== '') ? (float) $_POST['diskon_persen'] : 0;

    $gambar_sql = $gambar_nama ? "'$gambar_nama'" : "NULL";
    $query = "INSERT INTO barang (nama_barang, harga, stok, gambar, diskon_nominal, diskon_persen) VALUES ('$nama_barang', $harga, $stok, $gambar_sql, $diskon_nominal, $diskon_persen)";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: /gudang/barang.php");
        exit();
    } else {
        $error = "Gagal menambah data: " . mysqli_error($koneksi);
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Tambah Barang Baru</h3>
    <a href="/gudang/barang.php" class="btn btn-outline-secondary rounded-pill px-4">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow-sm border-0 rounded-4" style="max-width: 600px;">
    <div class="card-body p-4">
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger border-0 rounded-3"><i class="bi bi-exclamation-triangle"></i> <?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-4">
                <label for="nama_barang" class="form-label fw-bold text-muted small">Nama Barang</label>
                <input type="text" class="form-control rounded-3 bg-light border-0 p-3" id="nama_barang" name="nama_barang" placeholder="Masukkan nama barang..." required>
            </div>
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="harga" class="form-label fw-bold text-muted small">Harga (Rp)</label>
                    <input type="number" class="form-control rounded-3 bg-light border-0 p-3" id="harga" name="harga" placeholder="0" required min="0">
                </div>
                <div class="col-md-6">
                    <label for="stok" class="form-label fw-bold text-muted small">Stok Awal</label>
                    <input type="number" class="form-control rounded-3 bg-light border-0 p-3" id="stok" name="stok" placeholder="0" required min="0">
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="diskon_nominal" class="form-label fw-bold text-muted small">Potongan Harga (Rp)</label>
                    <input type="number" class="form-control rounded-3 bg-light border-0 p-3" id="diskon_nominal" name="diskon_nominal" placeholder="0" min="0" oninput="document.getElementById('diskon_persen').disabled = this.value > 0; document.getElementById('diskon_persen').value = this.value > 0 ? '' : document.getElementById('diskon_persen').value;">
                </div>
                <div class="col-md-6">
                    <label for="diskon_persen" class="form-label fw-bold text-muted small">Diskon (%)</label>
                    <input type="number" class="form-control rounded-3 bg-light border-0 p-3" id="diskon_persen" name="diskon_persen" placeholder="0" min="0" max="100" step="0.01" oninput="document.getElementById('diskon_nominal').disabled = this.value > 0; document.getElementById('diskon_nominal').value = this.value > 0 ? '' : document.getElementById('diskon_nominal').value;">
                </div>
            </div>
            <div class="mb-4">
                <label for="gambar" class="form-label fw-bold text-muted small">Gambar Barang (Opsional)</label>
                <input type="file" class="form-control rounded-3 bg-light border-0 p-2" id="gambar" name="gambar" accept="image/*">
            </div>
            
            <hr class="border-dashed text-muted my-4">
            
            <div class="d-flex justify-content-end gap-2">
                <a href="/gudang/barang.php" class="btn btn-light rounded-pill px-4">Batal</a>
                <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Simpan Barang</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
