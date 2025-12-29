<?php

class Database {

    public $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "pramuka");

        if ($this->conn->connect_error) {
            die("Koneksi database gagal: " . $this->conn->connect_error);
        }
    }
}
