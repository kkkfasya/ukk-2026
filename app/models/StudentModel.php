<?php
class StudentModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getStudentByNisn($nisn) {
        $this->db->query("SELECT * FROM student WHERE nisn = :nisn");
        $this->db->bind(':nisn', $nisn);
        return $this->db->single();
    }

    public function registerStudent($nisn, $class) {
        $this->db->query("INSERT INTO student (nisn, class) VALUES (:nisn, :class) ON DUPLICATE KEY UPDATE class = :class");
        $this->db->bind(':nisn', $nisn);
        $this->db->bind(':class', $class);
        return $this->db->execute();
    }
}
