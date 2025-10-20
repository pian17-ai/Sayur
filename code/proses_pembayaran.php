<?php
session_start();
require_once 'conn.php';
$db = new Database;
$conn = $db->conn;

if (empty($_POST['id_order']) || empty($_POST['metode_pembayaran'])) {
    echo "Data tidak lengkap.";
    exit;
}
$idOrder = (int)$_POST['id_order'];
$metode  = $_POST['metode_pembayaran'];

// Simpan metode sementara ke orders (so user can continue on next page)
$sql = "UPDATE orders SET metode_pembayaran = ? WHERE id_order = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $metode, $idOrder);
$stmt->execute();

// Redirect ke halaman sesuai metode
if ($metode === 'COD' || stripos($metode,'cod')!==false) {
    header("Location: cod.php?id_order={$idOrder}");
    exit;
} elseif (stripos($metode,'e-wallet')!==false || stripos($metode,'ewallet')!==false) {
    header("Location: ewallet.php?id_order={$idOrder}");
    exit;
} else {
    // anggap transfer bank
    header("Location: bank.php?id_order={$idOrder}");
    exit;
}
?>