<?php
// database.php

class Database {
    private $host = "localhost";
    private $db_name = "db_simulasi_pbo_ti1c_giatjohannasrulloh"; // Sesuaikan dengan nama databasemu di Tahap 1
    private $username = "root";
    private $password = ""; // Kosongkan jika menggunakan XAMPP bawaan
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
                $this->username, 
                $this->password
            );
            // Mengatur error mode PDO ke Exception untuk mempermudah debugging
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Koneksi database gagal: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>