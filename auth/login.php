<?php
session_start();
require __DIR__ . '/../config/koneksi.php';


$query_cek = "SELECT COUNT(*) as total FROM pegawai";
$result_cek = mysqli_query($koneksi, $query_cek);
$row_cek = mysqli_fetch_assoc($result_cek);
if ($row_cek['total'] == 0) {
    header("Location: /auth/setup.php");
    exit();
}


if (isset($_SESSION['user_id'])) {
    if ($_SESSION['jabatan'] == 'Admin') {
        header("Location: /gudang/barang.php");
    } elseif ($_SESSION['jabatan'] == 'Manajer') {
        header("Location: /laporan/rekap.php");
    } else {
        header("Location: /kasir/index.php");
    }
    exit();
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $pin_input = $_POST['pin'];

    $query = "SELECT * FROM pegawai WHERE email = '$email'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);


        if (password_verify($pin_input, $row['pin'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['nama_lengkap'];
            $_SESSION['jabatan'] = $row['jabatan'];
            $_SESSION['login_sukses'] = true;

            if ($row['jabatan'] == 'Admin') {
                header("Location: /gudang/barang.php");
            } elseif ($row['jabatan'] == 'Manajer') {
                header("Location: /laporan/rekap.php");
            } else {
                header("Location: /kasir/index.php");
            }
            exit();
        } else {
            $error = "Email atau PIN salah!";
        }
    } else {
        $error = "Email atau PIN salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KasirCring</title>
    <link rel="icon" href="../assets/favicon.png" type="image/png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #eef2f9;
            font-family: 'Nunito', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }

        .login-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
        }

        .form-section {
            padding: 3rem 4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            height: 100%;
        }

        .illustration-section {
            background-color: #fcfcfc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .illustration-section img {
            max-width: 100%;
            height: auto;
        }

        .hello-text {
            font-size: 2.5rem;
            font-weight: 800;
            color: #2d3748;
            margin-bottom: 0.2rem;
        }

        .sub-text {
            color: #718096;
            font-size: 1.1rem;
            margin-bottom: 2.5rem;
        }

        .form-control-custom {
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            background-color: #f7fafc;
            border: 1px solid #e2e8f0;
            color: #4a5568;
        }

        .form-control-custom:focus {
            box-shadow: none;
            border-color: #20c997;
            background-color: #ffffff;
        }

        .btn-login {
            background-color: #20c997;
            color: white;
            border-radius: 50px;
            padding: 0.75rem;
            font-weight: 700;
            font-size: 1.1rem;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #1aa179;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(32, 201, 151, 0.3);
        }

        .forgot-link {
            color: #a0aec0;
            text-decoration: none;
            font-size: 0.9rem;
            text-decoration: underline;
        }

        .forgot-link:hover {
            color: #718096;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-10">
                <div class="login-card row g-0 mx-auto">

                    <div class="col-md-5 form-section">
                        <h1 class="hello-text">KasirCring</h1>
                        <p class="sub-text text-nowrap">Bunyi Cring-nya, Terasa Untungnya!</p>

                        <?php if ($error != ''): ?>
                            <div class="alert alert-danger py-2" style="border-radius: 10px; font-size: 0.9rem;"><?= $error ?></div>
                        <?php endif; ?>

                        <form action="" method="POST">
                            <div class="mb-3">
                                <input type="email" class="form-control form-control-custom" id="email" name="email" placeholder="Email: (xxx@xxx.com)" required>
                            </div>
                            <div class="mb-4">
                                <input type="password" class="form-control form-control-custom" id="pin" name="pin" placeholder="Masukkan PIN" required minlength="6" maxlength="6" pattern="\d{6}" title="Masukkan 6 digit angka PIN">
                            </div>
                            <button type="submit" class="btn btn-login w-100 mb-3">Masuk</button>
                        </form>
                    </div>


                    <div class="col-md-7 illustration-section d-none d-md-flex">
                        <img src="/assets/cashier_illustration.png" alt="Cashier Illustration">
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>