<?php
session_start();
require_once 'conn.php';
$db = new Database;
$conn = $db->conn;

if (empty($_SESSION['pembeli']['id_pembeli'])) {
    header("Location: login.php");
    exit;
}

$idPembeli = $_SESSION['pembeli']['id_pembeli'];

// Ambil alamat dari pembeli
$res = $conn->query("SELECT alamat FROM pembeli WHERE id_pembeli = $idPembeli LIMIT 1");
if (!$res || $res->num_rows === 0) {
    echo "Alamat belum diisi. Silakan update di profil.";
    exit;
}
$row = $res->fetch_assoc();
$alamat = $row['alamat'];

$cart = json_decode($_POST['cart'], true);
if (!is_array($cart) || count($cart) === 0) {
    echo "Keranjang kosong.";
    exit;
}

$conn->begin_transaction();
try {
    // 1. Insert ke tabel orders
    $stmtOrder = $conn->prepare("INSERT INTO orders (id_pembeli, alamat) VALUES (?, ?)");
    $stmtOrder->bind_param("is", $idPembeli, $alamat);
    $stmtOrder->execute();
    $idOrder = $stmtOrder->insert_id;
    $stmtOrder->close();

    // 2. Insert item ke order_items
    $stmtItem = $conn->prepare("INSERT INTO order_items (id_order, id_sayur, jumlah, harga_satuan) VALUES (?, ?, ?, ?)");
    foreach ($cart as $item) {
        $idSayur = (int)$item['id_sayur'];
        $qty     = (int)$item['qty'];

        // ambil harga dari tabel sayurs
        $resSayur = $conn->query("SELECT harga_sayur FROM sayurs WHERE id_sayur = $idSayur");
        $rowSayur = $resSayur->fetch_assoc();
        $harga = $rowSayur['harga_sayur'];

        $stmtItem->bind_param("iiii", $idOrder, $idSayur, $qty, $harga);
        $stmtItem->execute();

        // update stok
        $conn->query("UPDATE sayurs SET stok_sayur = stok_sayur - $qty WHERE id_sayur = $idSayur AND stok_sayur >= $qty");
    }
    $stmtItem->close();

    $conn->commit();

    echo "<script>
        localStorage.removeItem('cart');
        window.location='pembayaran.php?id_order=$idOrder';
    </script>";
    exit;

} catch (Exception $e) {
    $conn->rollback();
    echo "Terjadi kesalahan: " . htmlspecialchars($e->getMessage());
    exit;
}
