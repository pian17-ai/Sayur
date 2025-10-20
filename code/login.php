<?php
// Selalu mulai session paling awal
session_start();
require_once __DIR__ . '/conn.php';

$db   = new Database();
$conn = $db->conn;

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        // Cari user berdasarkan email
        $stmt = $conn->prepare("SELECT * FROM pembeli WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();

            // Verifikasi password
            if (password_verify($password, $row['password'])) {
                // Simpan data user di session
                $_SESSION['pembeli'] = [
                    'id_pembeli'   => $row['id_pembeli'],
                    'nama_pembeli' => $row['nama_pembeli'],
                    'email'        => $row['email']
                ];

                // Tambahan variabel session yang kamu minta
                $_SESSION['nama_pembeli'] = $row['nama_pembeli'];

                header("Location: index.php");
                exit;
            } else {
                $message = "Password salah.";
            }
        } else {
            $message = "Email tidak ditemukan.";
        }
        $stmt->close();
    } else {
        $message = "Silakan isi email dan password.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Toko Sayur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Login</h4>
                </div>
                <div class="card-body">
                    <?php if ($message): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Masuk</button>
                    </form>
                    <p class="mt-3 mb-0 text-center">
                        Belum punya akun? <a href="register.php">Daftar di sini</a>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
