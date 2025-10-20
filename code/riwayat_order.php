<?php
session_start();
require_once 'conn.php';
$db = new Database;
$conn = $db->conn;

// pastikan user login
if (empty($_SESSION['pembeli']['id_pembeli'])) {
    header("Location: login.php");
    exit;
}
$idPembeli = $_SESSION['pembeli']['id_pembeli'];

$sql = "SELECT o.id_order, o.alamat, o.metode_pembayaran, o.status, o.created_at,
               s.nama_sayur, oi.jumlah, oi.harga_satuan
        FROM orders o
        LEFT JOIN order_items oi ON o.id_order = oi.id_order
        LEFT JOIN sayurs s ON oi.id_sayur = s.id_sayur
        WHERE o.id_pembeli = ?
        ORDER BY o.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $idPembeli);
$stmt->execute();
$res = $stmt->get_result();
$stmt->close();
?>
<!doctype html>
<html>
<head>
  <title>Riwayat Order</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
  <h3>Riwayat Order</h3>
  <table class="table table-bordered">
    <thead class="table-light">
      <tr>
        <th>Order</th>
        <th>Produk</th>
        <th>Jumlah</th>
        <th>Harga</th>
        <th>Status</th>
        <th>Tanggal</th>
      </tr>
    </thead>
    <tbody>
    <?php if ($res->num_rows > 0): ?>
      <?php while ($row = $res->fetch_assoc()): ?>
        <tr>
          <td>#<?= $row['id_order'] ?></td>
          <td><?= htmlspecialchars($row['nama_sayur'] ?? '-') ?></td>
          <td><?= $row['jumlah'] ?? '-' ?></td>
          <td><?= isset($row['harga_satuan']) ? 'Rp'.number_format($row['harga_satuan'],0,',','.') : '-' ?></td>
          <td><?= $row['status'] ?></td>
          <td><?= $row['created_at'] ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
        <tr>
          <td colspan="6" class="text-center text-muted">Belum ada pesanan.</td>
        </tr>
    <?php endif; ?>
    </tbody>
  </table>
</body>
</html>
