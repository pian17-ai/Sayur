<?php
session_start(); // wajib sebelum output HTML

require_once __DIR__ . '/conn.php';
$db = new Database();
$conn = $db->conn;

$kategori = $conn->query("SELECT * FROM kategori_sayur ORDER BY nama_kategori");

// siapkan foto profil default
$fotoUrl = "assets/img/default-avatar.png";
if (!empty($_SESSION['pembeli']['id_pembeli'])) {
    $idPembeli = $_SESSION['pembeli']['id_pembeli'];
    $stmt = $conn->prepare("SELECT foto FROM pembeli WHERE id_pembeli=? LIMIT 1");
    $stmt->bind_param("i", $idPembeli);
    $stmt->execute();
    $stmt->bind_result($foto);
    $stmt->fetch();
    $stmt->close();
    if (!empty($foto)) {
        $fotoUrl = "uploads/profil/" . $foto;
    }
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container">
    <a class="navbar-brand" href="/sayur/index.php">VeCok</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="/sayur/index.php">Home</a>
        </li>

        <!-- Dropdown Kategori -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="kategoriMenu"
             role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Kategori
          </a>
          <ul class="dropdown-menu" aria-labelledby="kategoriMenu">
            <?php while ($row = $kategori->fetch_assoc()): ?>
              <li>
                <a class="dropdown-item" href="kategori.php?id=<?= $row['id_kategori'] ?>">
                  <?= htmlspecialchars($row['nama_kategori']) ?>
                </a>
              </li>
            <?php endwhile; ?>
          </ul>
        </li>

        <?php if (!empty($_SESSION['nama_pembeli'])): ?>
          <!-- User login -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userMenu"
               role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <img src="<?= $fotoUrl ?>" alt="Profil" 
                   class="rounded-circle me-2" style="width:32px;height:32px;object-fit:cover;">
              <span><?= htmlspecialchars($_SESSION['nama_pembeli']) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
              <li><a class="dropdown-item" href="profil.php">Profil</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <!-- Belum login -->
          <li class="nav-item">
            <a class="nav-link" href="/sayur/register.php">Login / Register</a>
          </li>
        <?php endif; ?>

        <li class="nav-item">
          <a class="btn btn-outline-light ms-2" href="#" data-bs-toggle="modal" data-bs-target="#cartModal">
            Keranjang (0)
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Tambahkan script JS bootstrap agar dropdown aktif -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
