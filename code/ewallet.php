<?php
session_start();
require_once 'conn.php';
$db = new Database;
$conn = $db->conn;

if (empty($_GET['id_order'])) {
  echo "ID order tidak ditemukan.";
  exit;
}
$idOrder = (int)$_GET['id_order'];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Pembayaran E-Wallet / QRIS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f0f2f5;
    }
    .fade-in {
      opacity: 0;
      visibility: hidden;
      transform: translateY(10px);
      transition: all 0.4s ease-in-out;
    }
    .fade-in.show {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }
    .wallet-box {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 10px;
      padding: 15px;
      margin-top: 15px;
      text-align: center;
      box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    }
  </style>
</head>
<body>
<div class="container py-5">
  <div class="card shadow-lg p-4 mx-auto" style="max-width:600px;">
    <h3 class="text-center mb-4 text-primary">📱 Pembayaran via E-Wallet / QRIS</h3>

    <form method="post" action="save_payment.php" id="formEwallet">
      <input type="hidden" name="id_order" value="<?= $idOrder ?>">

      <!-- Pilih metode -->
      <div class="mb-3">
        <label class="form-label fw-bold">Pilih Metode E-Wallet</label>
        <select name="metode" id="metodeSelect" class="form-select" required>
          <option value="">-- Pilih Metode --</option>
          <option value="E-Wallet - QRIS">QRIS (Umum)</option>
          <option value="E-Wallet - OVO">OVO</option>
          <option value="E-Wallet - DANA">DANA</option>
          <option value="E-Wallet - GoPay">GoPay</option>
        </select>
      </div>

      <!-- Container untuk QRIS -->
      <div id="qrisContainer" class="text-center mt-4 fade-in">
        <img src="assets/img/qris_toko.jpeg" alt="QRIS Toko" class="img-fluid rounded shadow-sm mb-3" style="max-width:250px;">
        <p class="text-muted small">Scan QR di atas menggunakan aplikasi e-wallet kamu.</p>
      </div>

      <!-- Container untuk nomor e-wallet -->
      <div id="walletNumberContainer" class="wallet-box fade-in">
        <h5 class="mb-1">Nomor E-Wallet Tujuan:</h5>
        <div id="walletNumber" class="fw-bold text-primary fs-5">-</div>
        <p class="text-muted small mb-0 mt-2">Salin nomor di atas dan lakukan pembayaran sesuai nominal pesanan.</p>
      </div>

      <div class="alert alert-info small mt-4">
        Setelah memilih metode dan melakukan pembayaran, klik tombol konfirmasi di bawah.
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-lg">
          ✅ Saya Sudah Membayar
        </button>
      </div>
    </form>
  </div>
</div>

<script>
const metodeSelect = document.getElementById('metodeSelect');
const qrisBox = document.getElementById('qrisContainer');
const walletBox = document.getElementById('walletNumberContainer');
const walletNumber = document.getElementById('walletNumber');

// fungsi buat nomor acak
function randomNumber(length = 8) {
  let num = '';
  for (let i = 0; i < length; i++) num += Math.floor(Math.random() * 10);
  return num;
}

// fungsi untuk tampil / sembunyi dengan transisi
function showElement(el) {
  el.classList.add('show');
}
function hideElement(el) {
  el.classList.remove('show');
}

// sembunyikan semua dulu di awal
hideElement(qrisBox);
hideElement(walletBox);

// event saat pilih metode berubah
metodeSelect.addEventListener('change', function() {
  const val = this.value;
  hideElement(qrisBox);
  hideElement(walletBox);

  if (val === 'E-Wallet - QRIS') {
    showElement(qrisBox);
  } else if (val === 'E-Wallet - OVO' || val === 'E-Wallet - DANA' || val === 'E-Wallet - GoPay') {
    const prefix = {
      'E-Wallet - OVO': '081',
      'E-Wallet - DANA': '085',
      'E-Wallet - GoPay': '087'
    };
    const nomor = prefix[val] + randomNumber(8);
    walletNumber.textContent = nomor;
    showElement(walletBox);
  }
});
</script>

</body>
</html>
