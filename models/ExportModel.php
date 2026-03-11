<?php

// models/ExportModel.php

require_once 'include/Database.php';

class ExportModel {
    private $db;

    public function __construct() {
        // Kapcsolat létrehozása a Database osztályon keresztül
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Felhasználói adatok lekérése
    public function getUserData() {
        try {
            $query = "SELECT id, username, password, email, created_at, isadmin FROM users";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Hiba történt az adatok lekérésekor: " . $e->getMessage();
            return [];
        }
    }
}
