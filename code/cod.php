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
  <title>Pembayaran COD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="card shadow-lg p-4 mx-auto" style="max-width:600px;">
    <h3 class="text-center mb-4 text-success">💵 Pembayaran COD</h3>
    <p class="text-muted">Pesanan kamu akan dikirim dan pembayaran dilakukan saat kurir tiba di alamat tujuan.</p>

    <form method="post" action="save_payment.php">
      <input type="hidden" name="id_order" value="<?= $idOrder ?>">
      <input type="hidden" name="metode" value="COD">
      <div class="d-grid">
        <button type="submit" class="btn btn-success btn-lg mt-3">
          Konfirmasi COD
        </button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
