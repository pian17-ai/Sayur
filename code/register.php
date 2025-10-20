<?php
session_start();
require_once __DIR__ . '/conn.php'; // pastikan path betul

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil & validasi data
    $nama     = trim($_POST['nama']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $alamat   = trim($_POST['alamat']);
    $telepon  = trim($_POST['telepon']);

    if ($nama && $email && $password) {
        // Hash password
        $hash = password_hash($password, PASSWORD_BCRYPT);

        // cek apakah email sudah ada
        $cek = $conn->prepare("SELECT id_pembeli FROM pembeli WHERE email = ?");
        $cek->bind_param("s", $email);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $message = "Email sudah terdaftar, silakan <a href='login.php'>login</a>.";
        } else {
            // pakai default foto profil
            $fotoDefault = "default.jpg";

            $stmt = $conn->prepare(
                "INSERT INTO pembeli (nama_pembeli, email, password, alamat, telepon, foto)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("ssssss", $nama, $email, $hash, $alamat, $telepon, $fotoDefault);

            if ($stmt->execute()) {
                $message = "Pendaftaran berhasil! <a href='login.php'>Login sekarang</a>.";
            } else {
                $message = "Gagal mendaftar: " . $stmt->error;
            }
            $stmt->close();
        }
        $cek->close();
    } else {
        $message = "Nama, Email, dan Password wajib diisi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Toko Sayur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Daftar Akun</h4>
                </div>
                <div class="card-body">
                    <?php if ($message): ?>
                        <div class="alert alert-info"><?= $message ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="telepon" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-success w-100">Daftar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
