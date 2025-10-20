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
  <title>Pembayaran Bank Transfer</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card shadow-lg p-4 mx-auto" style="max-width:650px;">
    <h3 class="text-center mb-4 text-warning">🏦 Pembayaran via Transfer Bank</h3>
    <p class="text-muted text-center mb-4">Silakan pilih bank tujuan dan lakukan transfer sesuai nominal pesanan kamu.</p>

    <form method="post" action="save_payment.php">
      <input type="hidden" name="id_order" value="<?= $idOrder ?>">

      <div class="list-group mb-4">
        <label class="list-group-item">
          <input type="radio" name="metode" value="Bank - BCA" required> 
          <strong>BCA</strong> — 1234567890 (a/n Toko Sayur)
        </label>
        <label class="list-group-item">
          <input type="radio" name="metode" value="Bank - BNI"> 
          <strong>BNI</strong> — 0987654321 (a/n Toko Sayur)
        </label>
        <label class="list-group-item">
          <input type="radio" name="metode" value="Bank - Mandiri"> 
          <strong>Mandiri</strong> — 1122334455 (a/n Toko Sayur)
        </label>
      </div>

      <div class="alert alert-info small">
        Setelah transfer, simpan bukti pembayaran. (fitur upload bukti bisa ditambahkan nanti)
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-warning btn-lg text-white">
          📤 Konfirmasi Transfer
        </button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
