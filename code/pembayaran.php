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

// Ambil order
$sql = "SELECT * FROM orders WHERE id_order = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $idOrder);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Ambil item
$sql = "SELECT oi.jumlah, oi.harga_satuan, s.nama_sayur 
        FROM order_items oi 
        JOIN sayurs s ON oi.id_sayur = s.id_sayur
        WHERE oi.id_order = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $idOrder);
$stmt->execute();
$items = $stmt->get_result();
$stmt->close();
?>
<!doctype html>
<html>
<head>
  <title>Pembayaran</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
  <h3>Metode Pembayaran</h3>
  <p>Alamat: <?= htmlspecialchars($order['alamat']) ?></p>

  <table class="table">
    <thead><tr><th>Produk</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead>
    <tbody>
    <?php 
    $total = 0;
    while ($row = $items->fetch_assoc()): 
      $sub = $row['jumlah'] * $row['harga_satuan'];
      $total += $sub;
    ?>
      <tr>
        <td><?= htmlspecialchars($row['nama_sayur']) ?></td>
        <td><?= $row['jumlah'] ?></td>
        <td>Rp<?= number_format($row['harga_satuan'],0,',','.') ?></td>
        <td>Rp<?= number_format($sub,0,',','.') ?></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
    <tfoot>
      <tr><th colspan="3">Total</th><th>Rp<?= number_format($total,0,',','.') ?></th></tr>
    </tfoot>
  </table>

  <form action="proses_pembayaran.php" method="post">
    <input type="hidden" name="id_order" value="<?= $idOrder ?>">
    <div class="mb-3">
      <label>Metode Pembayaran</label>
      <select name="metode_pembayaran" class="form-select" required>
        <option value="Transfer Bank">Transfer Bank</option>
        <option value="COD">Bayar di Tempat (COD)</option>
        <option value="E-Wallet">E-Wallet</option>
      </select>
    </div>
    <button type="submit" class="btn btn-success">Konfirmasi Pembayaran</button>
  </form>
</body>
</html>
