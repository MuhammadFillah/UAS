<?php
// config/database.php

class Database {
    private $host = "localhost";
    private $port = "5432"; // Port default PostgreSQL
    private $db_name = "db_bioskop";
    private $username = "postgres"; // Sesuaikan dengan username pgAdmin Anda
    private $password = "Pill3010."; // Masukkan password pgAdmin Anda
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            // String koneksi khusus PostgreSQL (pgsql)
            $this->conn = new PDO("pgsql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Koneksi database gagal: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>