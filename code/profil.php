   <?php
session_start();
require_once 'conn.php';
$db   = new Database;
$conn = $db->conn;

if (empty($_SESSION['pembeli']['id_pembeli'])) {
    header("Location: login.php");
    exit;
}

$idPembeli = $_SESSION['pembeli']['id_pembeli'];
$msg = "";

// ==== UPDATE PROFIL ====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['updateProfil'])) {
    $nama   = $_POST['nama'];
    $email  = $_POST['email'];
    $alamat = $_POST['alamat'];

    // cek upload foto
    $fotoBaru = null;
    if (!empty($_FILES['foto']['name'])) {
        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

        // hanya izinkan .png
        if ($ext === 'png') {
            $fileName = "profil_" . $idPembeli . "." . $ext;
            $uploadDir = "uploads/profil/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $target = $uploadDir . $fileName;
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $target)) {
                $fotoBaru = $fileName;
                $_SESSION['foto'] = $fotoBaru; // update session
            } else {
                $msg = "Gagal upload foto. Periksa permission folder uploads/profil!";
            }
        } else {
            $msg = "Hanya file .png yang diperbolehkan!";
        }
    }

    if ($fotoBaru) {
        $stmt = $conn->prepare("UPDATE pembeli SET nama_pembeli=?, email=?, alamat=?, foto=? WHERE id_pembeli=?");
        $stmt->bind_param("ssssi", $nama, $email, $alamat, $fotoBaru, $idPembeli);
    } else {
        $stmt = $conn->prepare("UPDATE pembeli SET nama_pembeli=?, email=?, alamat=? WHERE id_pembeli=?");
        $stmt->bind_param("sssi", $nama, $email, $alamat, $idPembeli);
    }
    $stmt->execute();
    $stmt->close();

    $_SESSION['nama_pembeli'] = $nama;
    if (empty($msg)) $msg = "Profil berhasil diperbarui!";
}

// ==== UPDATE PASSWORD ====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['updatePassword'])) {
    $pass1 = $_POST['password'];
    $pass2 = $_POST['password2'];

    if ($pass1 === $pass2 && !empty($pass1)) {
        $hash = password_hash($pass1, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE pembeli SET password=? WHERE id_pembeli=?");
        $stmt->bind_param("si", $hash, $idPembeli);
        $stmt->execute();
        $stmt->close();
        $msg = "Password berhasil diganti!";
    } else {
        $msg = "Password tidak cocok atau kosong.";
    }
}

// ==== AMBIL DATA USER ====
$stmt = $conn->prepare("SELECT nama_pembeli, email, alamat, foto FROM pembeli WHERE id_pembeli=?");
$stmt->bind_param("i", $idPembeli);
$stmt->execute();
$stmt->bind_result($nama, $email, $alamat, $foto);
$stmt->fetch();
$stmt->close();

$fotoUrl = $foto ? "uploads/profil/" . $foto . "?t=" . time() : "assets/img/default-avatar.png";
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profil Saya</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .avatar {
      width: 120px; height: 120px;
      object-fit: cover;
      border-radius: 50%;
      border: 3px solid #ddd;
    }
    .back-btn {
      border-radius: 50px;
      transition: all 0.3s ease;
    }
    .back-btn:hover {
      background-color: #212529;
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    }
  </style>
</head>
<body class="container py-5">

  <h3 class="mb-4">Profil Saya</h3>

  <?php if (!empty($msg)): ?>
    <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <!-- FORM PROFIL -->
  <form method="post" enctype="multipart/form-data" class="mb-4">
    <input type="hidden" name="updateProfil" value="1">

    <div class="mb-3 text-center">
      <img src="<?= $fotoUrl ?>" class="avatar mb-2" alt="Foto Profil"><br>
      <input type="file" name="foto" class="form-control mt-2" accept=".png">
    </div>

    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($nama) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <textarea name="alamat" class="form-control" rows="2"><?= htmlspecialchars($alamat) ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">💾 Simpan Profil</button>
  </form>

  <!-- Tombol toggle ganti password -->
  <button type="button" class="btn btn-sm btn-outline-primary mb-3" 
          data-bs-toggle="collapse" data-bs-target="#passwordSection">
    🔑 Ganti Password
  </button>

  <!-- Form ganti password -->
  <div id="passwordSection" class="collapse">
    <form method="post" class="card card-body shadow-sm">
      <input type="hidden" name="updatePassword" value="1">
      <div class="mb-3">
        <label class="form-label">Password Baru</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="password2" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-success">✔ Update Password</button>
    </form>
  </div>

  <!-- Tombol kembali -->
  <div class="text-center mt-5">
    <a href="index.php" class="btn btn-outline-dark px-4 py-2 shadow-sm back-btn">
      <i class="bi bi-house-door-fill"></i> Kembali ke Beranda
    </a>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
