<?php
require_once 'include/Database.php';

class ContactModel {
    private $db;

    public function __construct() {
        // Kapcsolat létrehozása a Database osztályon keresztül
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Üzenet mentése az adatbázisba
    public function saveMessage($email, $phone, $message) {
        try {
            $query = "INSERT INTO adminmessages (email, phone, message) VALUES (:email, :phone, :message)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':message', $message);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Hiba történt az üzenet mentésekor: " . $e->getMessage();
            return false;
        }
    }
}
