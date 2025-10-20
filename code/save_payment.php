<?php
session_start();
require_once 'conn.php';
$db = new Database;
$conn = $db->conn;

if (empty($_POST['id_order']) || empty($_POST['metode'])) {
    echo "Data tidak lengkap.";
    exit;
}

$idOrder = (int)$_POST['id_order'];
$metode  = $_POST['metode'];

// Update metode pembayaran dan status
$sql = "UPDATE orders SET metode_pembayaran = ?, status = 'Menunggu Pembayaran' WHERE id_order = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $metode, $idOrder);

if ($stmt->execute()) {
    echo "
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
    <div class='container text-center py-5'>
      <div class='alert alert-success shadow-lg p-4'>
        <h4>✅ Metode pembayaran tersimpan!</h4>
        <p>Metode: <b>$metode</b></p>
        <p class='text-muted'>Kamu akan dialihkan ke halaman utama dalam <b id=\"countdown\">5</b> detik...</p>

        <div class='d-flex justify-content-center gap-3 mt-4'>
          <a href='index.php' class='btn btn-primary'>⬅️ Kembali ke Halaman Utama</a>
          <a href='riwayat_order.php' class='btn btn-success'>📜 Lihat Riwayat Order</a>
        </div>
      </div>
    </div>

    <script>
      let time = 5;
      const countdownEl = document.getElementById('countdown');
      const interval = setInterval(() => {
        time--;
        countdownEl.textContent = time;
        if (time <= 0) {
          clearInterval(interval);
          window.location.href = 'index.php';
        }
      }, 1000);
    </script>
    ";
} else {
    echo "<div class='alert alert-danger'>Gagal menyimpan: {$conn->error}</div>";
}
?>
