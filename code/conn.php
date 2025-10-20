<?php
class Database {
    private $host     = 'localhost';
    private $user     = 'pma';
    private $password = 'pmapass';
    private $db       = 'sayur';

    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->password, $this->db);

        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }
}

// --- buat instance supaya variabel $conn tersedia ---
$db   = new Database();
$conn = $db->conn;
