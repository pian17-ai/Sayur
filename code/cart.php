<?php
session_start();

$id_produk = $_POST['id_produk'] ?? null;

if ($id_produk) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // simpan id produk ke keranjang
    $_SESSION['cart'][] = $id_produk;
}

// pindahkan user ke halaman keranjang
header('Location: keranjang.php');
exit;
