<?php
require __DIR__ . '/../config/auth.php';
require __DIR__ . '/../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $jabatan = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $pin = $_POST['pin'];
    
    
    $check_email = mysqli_query($koneksi, "SELECT id FROM pegawai WHERE email = '$email'");
    if (mysqli_num_rows($check_email) > 0) {
        $error = "Email sudah terdaftar!";
    } else {
        $hashed_pin = password_hash($pin, PASSWORD_DEFAULT);
        $query = "INSERT INTO pegawai (nama_lengkap, no_hp, jabatan, email, pin) VALUES ('$nama_lengkap', '$no_hp', '$jabatan', '$email', '$hashed_pin')";
        
        if (mysqli_query($koneksi, $query)) {
            header("Location: /pegawai/pegawai.php");
            exit();
        } else {
            $error = "Gagal menambah data: " . mysqli_error($koneksi);
        }
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Tambah Pegawai Baru</h3>
    <a href="/pegawai/pegawai.php" class="btn btn-outline-secondary rounded-pill px-4">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow-sm border-0 rounded-4" style="max-width: 600px;">
    <div class="card-body p-4">
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger border-0 rounded-3"><i class="bi bi-exclamation-triangle"></i> <?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-4">
                <label for="nama_lengkap" class="form-label fw-bold text-muted small">Nama Lengkap</label>
                <input type="text" class="form-control rounded-3 bg-light border-0 p-3" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap..." required>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="no_hp" class="form-label fw-bold text-muted small">Nomor HP</label>
                    <input type="text" class="form-control rounded-3 bg-light border-0 p-3" id="no_hp" name="no_hp" placeholder="Contoh: 0812..." required>
                </div>
                <div class="col-md-6">
                    <label for="jabatan" class="form-label fw-bold text-muted small">Jabatan</label>
                    <select class="form-select rounded-3 bg-light border-0 p-3" id="jabatan" name="jabatan" required>
                        <option value="Kasir">Kasir</option>
                        <option value="Admin">Admin Gudang</option>
                        <option value="Manajer">Manajer</option>
                    </select>
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="email" class="form-label fw-bold text-muted small">Email (Untuk Login)</label>
                    <input type="email" class="form-control rounded-3 bg-light border-0 p-3" id="email" name="email" placeholder="email@contoh.com" required>
                </div>
                <div class="col-md-6">
                    <label for="pin" class="form-label fw-bold text-muted small">PIN 6 Angka (Untuk Login)</label>
                    <input type="password" class="form-control rounded-3 bg-light border-0 p-3" id="pin" name="pin" placeholder="Tidak disarankan menggunakan kombinasi tahun lahir" required minlength="6" maxlength="6" pattern="\d{6}" title="Harus berupa 6 digit angka">
                </div>
            </div>
            
            <hr class="border-dashed text-muted my-4">
            
            <div class="d-flex justify-content-end gap-2">
                <a href="/pegawai/pegawai.php" class="btn btn-light rounded-pill px-4">Batal</a>
                <button type="submit" class="btn btn-primary-custom rounded-pill px-4">Simpan Pegawai</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
