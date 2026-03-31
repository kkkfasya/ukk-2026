<?php
class AspirationModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function submitAspiration($nisn, $id_category, $location, $description) {
        try {
            $this->db->query("INSERT INTO input_aspirasi (nisn, id_category, location, description) VALUES (:nisn, :id_category, :location, :description)");
            $this->db->bind(':nisn', $nisn);
            $this->db->bind(':id_category', $id_category);
            $this->db->bind(':location', $location);
            $this->db->bind(':description', $description);
            $this->db->execute();
            
            $id_report = $this->db->lastInsertId();

            $this->db->query("INSERT INTO aspirasi (id_report, id_category, status) VALUES (:id_report, :id_category, 'Menunggu')");
            $this->db->bind(':id_report', $id_report);
            $this->db->bind(':id_category', $id_category);
            $this->db->execute();

            return $id_report;

        } catch (Exception $e) {
            return false;
        }
    }

    public function getAspirationByReportId($id_report) {
        $query = "SELECT ai.id_report, ai.nisn, s.class, ai.location, ai.description, ai.created_at, 
                         a.id_aspiration, a.status, a.feedback, c.category_description
                  FROM input_aspirasi ai
                  JOIN aspirasi a ON a.id_report = ai.id_report
                  JOIN category c ON a.id_category = c.id_category
                  LEFT JOIN student s ON ai.nisn = s.nisn
                  WHERE ai.id_report = :id_report";
        $this->db->query($query);
        $this->db->bind(':id_report', $id_report);
        return $this->db->single();
    }

    public function getAspirationsByNisn($nisn) {
        $query = "SELECT ai.id_report, ai.location, ai.description, ai.created_at, 
                         a.status, a.feedback, c.category_description
                  FROM input_aspirasi ai
                  JOIN aspirasi a ON a.id_report = ai.id_report
                  JOIN category c ON a.id_category = c.id_category
                  WHERE ai.nisn = :nisn
                  ORDER BY ai.created_at DESC";
        $this->db->query($query);
        $this->db->bind(':nisn', $nisn);
        return $this->db->resultSet();
    }

    public function getAllAspirations() {
        $query = "SELECT ai.id_report, ai.nisn, s.class, ai.location, ai.description, ai.created_at, 
                         a.id_aspiration, a.status, a.feedback, c.category_description
                  FROM input_aspirasi ai
                  JOIN aspirasi a ON a.id_report = ai.id_report
                  JOIN category c ON a.id_category = c.id_category
                  LEFT JOIN student s ON ai.nisn = s.nisn
                  ORDER BY ai.created_at DESC";
        $this->db->query($query);
        return $this->db->resultSet();
    }

    public function updateAspirationStatus($id_aspiration, $status, $feedback) {
        $this->db->query("UPDATE aspirasi SET status = :status, feedback = :feedback WHERE id_aspiration = :id_aspiration");
        $this->db->bind(':id_aspiration', $id_aspiration);
        $this->db->bind(':status', $status);
        $this->db->bind(':feedback', $feedback);
        return $this->db->execute();
    }

    public function deleteAspiration($id_report) {
        $this->db->query("DELETE FROM input_aspirasi WHERE id_report = :id_report");
        $this->db->bind(':id_report', $id_report);
        return $this->db->execute();
    }
}
