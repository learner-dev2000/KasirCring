<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: /gudang/barang.php");
    exit();
}

$id = (int) $_GET['id'];
$query = "SELECT * FROM barang WHERE id = $id";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: /gudang/barang.php");
    exit();
}

$row = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $harga = (int) $_POST['harga'];
    $stok = (int) $_POST['stok'];
    $diskon_nominal = (isset($_POST['diskon_nominal']) && $_POST['diskon_nominal'] !== '') ? (float) $_POST['diskon_nominal'] : 0;
    $diskon_persen = (isset($_POST['diskon_persen']) && $_POST['diskon_persen'] !== '') ? (float) $_POST['diskon_persen'] : 0;

    $update_gambar = "";
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['gambar']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . '/../uploads/' . $new_filename)) {
                
                if (!empty($row['gambar']) && file_exists(__DIR__ . '/../uploads/' . $row['gambar'])) {
                    unlink(__DIR__ . '/../uploads/' . $row['gambar']);
                }
                $update_gambar = ", gambar = '$new_filename'";
            }
        }
    }

    $update_query = "UPDATE barang SET nama_barang = '$nama_barang', harga = $harga, stok = $stok, diskon_nominal = $diskon_nominal, diskon_persen = $diskon_persen $update_gambar WHERE id = $id";
    
    if (mysqli_query($koneksi, $update_query)) {
        header("Location: /gudang/barang.php");
        exit();
    } else {
        $error = "Gagal mengubah data: " . mysqli_error($koneksi);
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Edit Data Barang</h3>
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
                <input type="text" class="form-control rounded-3 bg-light border-0 p-3" id="nama_barang" name="nama_barang" value="<?= htmlspecialchars($row['nama_barang']) ?>" required>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="harga" class="form-label fw-bold text-muted small">Harga (Rp)</label>
                    <input type="number" class="form-control rounded-3 bg-light border-0 p-3" id="harga" name="harga" value="<?= $row['harga'] ?>" required min="0">
                </div>
                <div class="col-md-6">
                    <label for="stok" class="form-label fw-bold text-muted small">Stok Saat Ini</label>
                    <input type="number" class="form-control rounded-3 bg-light border-0 p-3" id="stok" name="stok" value="<?= $row['stok'] ?>" required min="0">
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="diskon_nominal" class="form-label fw-bold text-muted small">Potongan Harga (Rp)</label>
                    <input type="number" class="form-control rounded-3 bg-light border-0 p-3" id="diskon_nominal" name="diskon_nominal" value="<?= $row['diskon_nominal'] > 0 ? $row['diskon_nominal'] : '' ?>" placeholder="0" min="0" oninput="document.getElementById('diskon_persen').disabled = this.value > 0; document.getElementById('diskon_persen').value = this.value > 0 ? '' : document.getElementById('diskon_persen').value;" <?= $row['diskon_persen'] > 0 ? 'disabled' : '' ?>>
                </div>
                <div class="col-md-6">
                    <label for="diskon_persen" class="form-label fw-bold text-muted small">Diskon (%)</label>
                    <input type="number" class="form-control rounded-3 bg-light border-0 p-3" id="diskon_persen" name="diskon_persen" value="<?= $row['diskon_persen'] > 0 ? $row['diskon_persen'] : '' ?>" placeholder="0" min="0" max="100" step="0.01" oninput="document.getElementById('diskon_nominal').disabled = this.value > 0; document.getElementById('diskon_nominal').value = this.value > 0 ? '' : document.getElementById('diskon_nominal').value;" <?= $row['diskon_nominal'] > 0 ? 'disabled' : '' ?>>
                </div>
            </div>

            <div class="mb-4">
                <label for="gambar" class="form-label fw-bold text-muted small">Gambar Barang (Opsional)</label>
                <?php if(!empty($row['gambar']) && file_exists(__DIR__ . '/../uploads/' . $row['gambar'])): ?>
                    <div class="mb-2">
                        <img src="/uploads/<?= htmlspecialchars($row['gambar']) ?>" alt="Preview" class="img-thumbnail rounded-3" style="max-height: 100px;">
                    </div>
                <?php endif; ?>
                <input type="file" class="form-control rounded-3 bg-light border-0 p-2" id="gambar" name="gambar" accept="image/*">
                <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
            </div>
            
            <hr class="border-dashed text-muted my-4">
            
            <div class="d-flex justify-content-end gap-2">
                <a href="/gudang/barang.php" class="btn btn-light rounded-pill px-4">Batal</a>
                <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Update Barang</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
