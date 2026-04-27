<?php
session_start();
require __DIR__ . '/../config/koneksi.php';

$query_cek = "SELECT COUNT(*) as total FROM pegawai";
$result_cek = mysqli_query($koneksi, $query_cek);
$row_cek = mysqli_fetch_assoc($result_cek);

if ($row_cek['total'] > 0) {
    header("Location: /auth/login.php");
    exit();
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $pin = $_POST['pin'];
    $jabatan = 'Manajer';
    
    $check_email = mysqli_query($koneksi, "SELECT id FROM pegawai WHERE email = '$email'");
    if (mysqli_num_rows($check_email) > 0) {
        $error = "Email sudah terdaftar!";
    } else {
        $hashed_pin = password_hash($pin, PASSWORD_DEFAULT);
        $query = "INSERT INTO pegawai (nama_lengkap, no_hp, jabatan, email, pin) VALUES ('$nama_lengkap', '$no_hp', '$jabatan', '$email', '$hashed_pin')";
        
        if (mysqli_query($koneksi, $query)) {
            header("Location: /auth/login.php");
            exit();
        } else {
            $error = "Gagal memproses data: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Kasir - KasirCring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            background-color: #f8fafc; 
            font-family: 'Nunito', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 2rem 0;
        }
        .setup-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            max-width: 500px;
            width: 100%;
            padding: 3rem;
            border: 1px solid #edf2f7;
        }
        .form-control-custom {
            border-radius: 12px;
            padding: 0.75rem 1.25rem;
            background-color: #f7fafc;
            border: 1px solid #e2e8f0;
        }
        .form-control-custom:focus {
            box-shadow: none;
            border-color: #20c997;
            background-color: #ffffff;
        }
        .btn-custom {
            background-color: #20c997;
            color: white;
            border-radius: 12px;
            padding: 0.75rem;
            font-weight: 700;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            background-color: #1aa179;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="setup-card mx-auto">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 80px; height: 80px;">
                            <span style="font-size: 2rem; color: #20c997;">📦</span>
                        </div>
                        <h2 class="fw-bold text-dark mb-1">Welcome to TokoKu!</h2>
                        <p class="text-muted">Buat akun Pemilik Toko untuk pertama kalinya.</p>
                    </div>

                    <?php if ($error != ''): ?>
                        <div class="alert alert-danger rounded-3 border-0 small py-2"><?= $error ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Nama Lengkap Pemilik</label>
                            <input type="text" class="form-control form-control-custom" name="nama_lengkap" placeholder="Masukkan nama..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Nomor HP</label>
                            <input type="text" class="form-control form-control-custom" name="no_hp" placeholder="0812..." required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">Email Utama</label>
                            <input type="email" class="form-control form-control-custom" name="email" placeholder="owner@tokoku.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted small fw-bold">PIN Akses (6 Angka)</label>
                            <input type="password" class="form-control form-control-custom" name="pin" placeholder="Tidak disarankan menggunakan kombinasi tahun lahir" required minlength="6" maxlength="6" pattern="\d{6}">
                        </div>
                        <button type="submit" class="btn btn-custom w-100">Selesaikan Instalasi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
