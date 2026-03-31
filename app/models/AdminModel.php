<?php
class AdminModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAdminByUsername($username) {
        $this->db->query("SELECT * FROM admin WHERE username = :username");
        $this->db->bind(':username', $username);
        return $this->db->single();
    }
}
