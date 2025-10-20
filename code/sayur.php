<?php
require_once __DIR__ . '/conn.php';

class Product {
    private $db;

    public function __construct(Database $database)
    {
        $this->db = $database->conn;
    }

    // Ambil semua data sayur
    public function getProducts() {
        return $this->db->query("SELECT * FROM sayurs");
    }

    // Ambil 1 sayur
    public function getProduct($id) {
        $id = intval($id);
        $result = $this->db->query("SELECT * FROM sayurs WHERE id_sayur=$id");
        return $result ? $result->fetch_assoc() : null;
    }

    // Tambah sayur
    public function insert($data) {
        $id    = intval($data['id_sayur']);
        $nama  = $this->db->real_escape_string($data['nama_sayur']);
        $harga = intval($data['harga_sayur']);
        $stok  = intval($data['stok_sayur']);
        return $this->db->query("INSERT INTO sayurs (id_sayur, nama_sayur, harga_sayur, stok_sayur)
                                 VALUES ($id, '$nama', $harga, $stok)");
    }

    // Update sayur
    public function update($data) {
        $id    = intval($data['id_sayur']);
        $nama  = $this->db->real_escape_string($data['nama_sayur']);
        $harga = intval($data['harga_sayur']);
        $stok  = intval($data['stok_sayur']);
        return $this->db->query("UPDATE sayurs
                                 SET nama_sayur='$nama', harga_sayur=$harga, stok_sayur=$stok
                                 WHERE id_sayur=$id");
    }

    // Hapus sayur
    public function delete($id) {
        $id = intval($id);
        return $this->db->query("DELETE FROM sayurs WHERE id_sayur=$id");
    }
}
