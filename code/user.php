<?php
require_once __DIR__ . '/conn.php';

class User {
    private $db;

    public function __construct(Database $database)
    {
        $this->db = $database->conn;
    }

    public function getUsers() {
        return $this->db->query("SELECT * FROM pembeli");
    }

    public function getUser($id) {
        $id = intval($id);
        $result = $this->db->query("SELECT * FROM pembeli WHERE id_pembeli=$id");
        return $result ? $result->fetch_assoc() : null;
    }

    public function insert($data) {
        $id     = intval($data['id_pembeli']);
        $nama   = $this->db->real_escape_string($data['nama_pembeli']);
        $no     = intval($data['no_pembeli']);
        $alamat = $this->db->real_escape_string($data['alamat_pembeli']);
        return $this->db->query("INSERT INTO pembeli (id_pembeli, nama_pembeli, no_pembeli, alamat_pembeli)
                                 VALUES ($id, '$nama', $no, '$alamat')");
    }

    public function update($data) {
        $id     = intval($data['id_pembeli']);
        $nama   = $this->db->real_escape_string($data['nama_pembeli']);
        $no     = intval($data['no_pembeli']);
        $alamat = $this->db->real_escape_string($data['alamat_pembeli']);
        return $this->db->query("UPDATE pembeli
                                 SET nama_pembeli='$nama', no_pembeli=$no, alamat_pembeli='$alamat'
                                 WHERE id_pembeli=$id");
    }

    public function delete($id) {
        $id = intval($id);
        return $this->db->query("DELETE FROM pembeli WHERE id_pembeli=$id");
    }
}
