<?php
class CategoryModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllCategories() {
        $this->db->query("SELECT * FROM category ORDER BY CASE WHEN category_description = 'Lainnya' THEN 1 ELSE 0 END, category_description ASC");
        return $this->db->resultSet();
    }

    public function getCategoryById($id) {
        $this->db->query("SELECT * FROM category WHERE id_category = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
}
