<?php
session_start();
require_once 'conn.php';
$db   = new Database;
$conn = $db->conn;

if (empty($_POST['id_order']) || empty($_POST['metode'])) {
    echo "Data tidak lengkap.";
    exit;
}

$idOrder   = (int)$_POST['id_order'];
$metode    = $_POST['metode'];
$idPembeli = $_SESSION['pembeli']['id_pembeli'];

// update metode pembayaran
$stmt = $conn->prepare("UPDATE `order` SET metode_pembayaran=? WHERE id_order=? AND id_pembeli=?");
$stmt->bind_param("sii", $metode, $idOrder, $idPembeli);
if ($stmt->execute()) {
    echo "<script>
        alert('Pembayaran dengan metode $metode berhasil disimpan!');
        window.location='index.php';
    </script>";
} else {
    echo "Gagal menyimpan metode pembayaran: ".$conn->error;
}
