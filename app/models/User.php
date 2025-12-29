<?php
require_once "../app/core/Database.php";

class User {

    private $db;

    public function __construct() {
        $this->db = (new Database)->conn;
    }

    // ================= LOGIN HASH ==================
    public function login($username) {
        $username = $this->db->real_escape_string($username);
        $sql = "SELECT * FROM users WHERE Username='$username' LIMIT 1";
        $q = $this->db->query($sql);
        return $q->fetch_assoc();
    }

    // ================= CRUD USER ==================
    public function getAll() {
        return $this->db->query("SELECT * FROM users ORDER BY IdUser DESC");
    }

    public function getById($id) {
        $id = intval($id);
        $q = $this->db->query("SELECT * FROM users WHERE IdUser=$id LIMIT 1");
        return $q->fetch_assoc();
    }

    public function add($data) {
        $Username = $data['Username'];
        $Password = $data['Password']; // hash
        $Role     = $data['Role'];

        $sql = "INSERT INTO users (Username, Password, Role)
                VALUES ('$Username', '$Password', '$Role')";
        return $this->db->query($sql);
    }

    public function update($data) {
        $IdUser   = intval($data['IdUser']);
        $Username = $data['Username'];
        $Role     = $data['Role'];

        // jika password kosong → skip update password
        if ($data['Password'] === null) {
            $sql = "UPDATE users SET 
                        Username='$Username',
                        Role='$Role'
                    WHERE IdUser=$IdUser";
        } else {
            $Password = $data['Password'];
            $sql = "UPDATE users SET 
                        Username='$Username',
                        Password='$Password',
                        Role='$Role'
                    WHERE IdUser=$IdUser";
        }

        return $this->db->query($sql);
    }

    public function delete($id) {
        $id = intval($id);
        return $this->db->query("DELETE FROM users WHERE IdUser=$id");
    }
}
