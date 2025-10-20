<?php
// ================== index.php ==================
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// ---- proses logout sebelum ada output ----
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

// ---- koneksi database ----
require_once 'conn.php';
$db   = new Database;
$conn = $db->conn;

// ---- ambil data produk ----
$products = $conn->query("SELECT * FROM sayurs ORDER BY nama_sayur");

// ---- ambil alamat & foto dari profil bila login ----
$alamat_default = "";
if (!empty($_SESSION['pembeli']['id_pembeli'])) {
    $idPembeli = $_SESSION['pembeli']['id_pembeli'];
    $res = $conn->query("SELECT alamat, foto FROM pembeli WHERE id_pembeli = $idPembeli LIMIT 1");
    if ($row = $res->fetch_assoc()) {
        $alamat_default = $row['alamat'] ?? "";
        $_SESSION['foto'] = $row['foto'] ?: "default.png";
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VeCok - Sayur Segar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { padding-top:88px; } /* lebih tinggi karena navbar makin besar */
    .card-img-top { object-fit:cover; height:180px; }
    .avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      object-fit: cover;
      margin-right: 8px;
    }
    .logo-brand {
      height: 48px;
      width: 48px;
      object-fit: cover;
      border-radius: 50%;
      margin-right: 10px;
    }
    .navbar {
      padding-top: 1rem !important;
      padding-bottom: 1rem !important;
    }
    .navbar-brand {
      font-size: 1.5rem;
      font-weight: bold;
    }
  </style>
</head>
<body>

<!-- ========== NAVBAR ========== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container">
    <!-- Logo besar di samping teks -->
    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="assets/img/wortel2.jpg" alt="Logo" class="logo-brand">
      VeCok
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" href="index.php">Home</a>
        </li>

        <?php if (!empty($_SESSION['nama_pembeli'])): ?>
          <!-- Dropdown user -->
          <li class="nav-item dropdown d-flex align-items-center">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userMenu" role="button"
               data-bs-toggle="dropdown" aria-expanded="false">
              <img src="uploads/profil/<?= htmlspecialchars($_SESSION['foto'] ?? 'default.png') ?>" 
                   alt="Foto Profil" class="avatar">
              <?= htmlspecialchars($_SESSION['nama_pembeli']) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
              <li><a class="dropdown-item" href="profil.php">Profil</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="?logout=1">Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="login.php">Login / Register</a>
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

<!-- ========== SLIDESHOW / CAROUSEL ========== -->
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <!-- Slide 1 -->
    <div class="carousel-item active">
      <img src="assets/slide/slide1.jpg" class="d-block w-100" style="height: 380px; object-fit: cover;" alt="Slide 1">
    </div>
    <!-- Slide 2 -->
    <div class="carousel-item">
      <img src="assets/slide/slide2.jpg" class="d-block w-100" style="height: 380px; object-fit: cover;" alt="Slide 2">
    </div>
    <!-- Slide 3 -->
    <div class="carousel-item">
      <img src="assets/slide/slide3.jpg" class="d-block w-100" style="height: 380px; object-fit: cover;" alt="Slide 3">
    </div>
  </div>

  <!-- Tombol navigasi -->
  <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>

  <!-- Indikator bulat -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
  </div>
</div>

<!-- ========== HEADER ========== -->
<header class="bg-light py-5">
  <div class="container text-center">
    <h1 class="display-6">Selamat datang di VeCok</h1>
    <p class="lead">Temukan sayur segar favoritmu — cepat, aman, mudah.</p>
  </div>
</header>

<!-- ========== LIST PRODUK ========== -->
<main class="container my-5">
  <div class="row g-4">
    <?php while ($row = $products->fetch_assoc()): ?>
      <div class="col-12 col-sm-6 col-md-4 col-lg-3">
        <div class="card h-100">
          <img src="assets/img/<?= htmlspecialchars($row['img']) ?>" 
               class="card-img-top" 
               alt="<?= htmlspecialchars($row['nama_sayur']) ?>">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title"><?= htmlspecialchars($row['nama_sayur']) ?></h5>
            <p class="card-text mb-4">Stok: <?= $row['stok_sayur'] ?> pcs</p>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <strong class="fs-5">Rp<?= number_format($row['harga_sayur'],0,',','.') ?></strong>
              <button class="btn btn-primary btn-sm"
                      data-bs-toggle="modal"
                      data-bs-target="#buyModal"
                      data-id="<?= $row['id_sayur'] ?>"
                      data-product="<?= htmlspecialchars($row['nama_sayur']) ?>"
                      data-price="<?= $row['harga_sayur'] ?>">Beli</button>
            </div>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</main>

<!-- ========== GOOGLE MAP ========== -->
<section class="container my-5">
  <h3 class="text-left mb-4">Lokasi Toko Kami</h3>
  <div class="d-flex justify-content-left">
    <div class="card shadow" style="width: 320px;">
      <div class="card-body p-2">
        <div class="ratio ratio-4x3 rounded">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.515133323118!2d110.4091231!3d-7.0651234!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e70f3fcd123456%3A0x123456789abcdef!2sLokasi%20Toko!5e0!3m2!1sid!2sid!4v1737456789012"
            style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== FOOTER ========== -->
<footer class="bg-dark text-light py-4">
  <div class="container text-center small">© 2025 VeCok — All rights reserved</div>
</footer>

<!-- ========== MODAL BELI ========== -->
<div class="modal fade" id="buyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Konfirmasi Pembelian</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p id="buyText">Memuat...</p>
        <div class="mb-3">
          <label for="quantity" class="form-label">Jumlah</label>
          <input id="quantity" type="number" class="form-control" value="1" min="1">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button id="confirmBuy" type="button" class="btn btn-primary">Tambahkan ke Keranjang</button>
      </div>
    </div>
  </div>
</div>

<!-- ========== MODAL KERANJANG ========== -->
<div class="modal fade" id="cartModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Keranjang</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="cartBody">
        <p class="text-muted">Keranjang kosong.</p>
        <div class="mt-3">
          <label for="alamat" class="form-label">Alamat Pengiriman</label>
          <textarea id="alamat" class="form-control" rows="2" placeholder="Masukkan alamat pengiriman Anda"><?= htmlspecialchars($alamat_default) ?></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        <button id="checkout" type="button" class="btn btn-success">Checkout</button>
      </div>
    </div>
  </div>
</div>

<!-- form tersembunyi untuk kirim cart + alamat -->
<form id="checkoutForm" action="proses_order.php" method="post" style="display:none;">
  <input type="hidden" name="cart" id="cartInput">
  <input type="hidden" name="alamat" id="alamatInput">
</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ================= JS Keranjang =================
const cart = [];
const cartCountButton = document.querySelector('.navbar .btn-outline-light');
const cartBody = document.getElementById('cartBody');

function saveCart(){ localStorage.setItem('cart', JSON.stringify(cart)); }
function loadCart(){
  const stored = localStorage.getItem('cart');
  if(stored) cart.push(...JSON.parse(stored));
}

function updateCartUI(){
  cartCountButton.textContent = `Keranjang (${cart.length})`;
  saveCart();
  if(cart.length === 0){
    cartBody.innerHTML = '<p class="text-muted">Keranjang kosong.</p>';
    return;
  }
  let html = '<div class="list-group">';
  cart.forEach((item, i)=>{
    html += `
      <div class="list-group-item d-flex justify-content-between align-items-center">
        <div>
          <div class="fw-bold">${item.product}</div>
          <small>Rp${item.price} × ${item.qty}</small>
        </div>
        <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${i})">Hapus</button>
      </div>`;
  });
  html += '</div>';
  html += `
    <div class="mt-3">
      <label for="alamat" class="form-label">Alamat Pengiriman</label>
      <textarea id="alamat" class="form-control" rows="2" placeholder="Masukkan alamat pengiriman Anda"><?= htmlspecialchars($alamat_default) ?></textarea>
    </div>`;
  cartBody.innerHTML = html;
}

window.removeFromCart = function(i){ cart.splice(i,1); updateCartUI(); };

const buyModal = document.getElementById('buyModal');
buyModal.addEventListener('show.bs.modal', e=>{
  const btn = e.relatedTarget;
  document.getElementById('buyText').textContent =
    `${btn.dataset.product} — Rp${btn.dataset.price}`;
  document.getElementById('quantity').value = 1;

  const confirmBtn = document.getElementById('confirmBuy');
  confirmBtn.dataset.id      = btn.dataset.id;
  confirmBtn.dataset.product = btn.dataset.product;
  confirmBtn.dataset.price   = btn.dataset.price;
});

document.getElementById('confirmBuy').addEventListener('click', ()=>{
  const id_sayur = document.getElementById('confirmBuy').dataset.id;
  const product  = document.getElementById('confirmBuy').dataset.product;
  const price    = parseInt(document.getElementById('confirmBuy').dataset.price);
  const qty      = parseInt(document.getElementById('quantity').value) || 1;

  cart.push({ id_sayur, product, price, qty });
  updateCartUI();
  bootstrap.Modal.getInstance(buyModal).hide();
  new bootstrap.Modal(document.getElementById('cartModal')).show();
});

document.getElementById('checkout').addEventListener('click', ()=>{
  if(cart.length === 0){ alert('Keranjang kosong.'); return; }
  const alamat = document.getElementById('alamat').value.trim();
  if(!alamat){ alert('Mohon isi alamat pengiriman.'); return; }
  document.getElementById('cartInput').value = JSON.stringify(cart);
  document.getElementById('alamatInput').value = alamat;
  document.getElementById('checkoutForm').submit();
});

loadCart();
updateCartUI();
</script>
</body>
</html>
