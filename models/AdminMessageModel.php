<?php
// models/MessageModel.php

require_once 'include/Database.php';

class MessageModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    // Üzenet mentése az adatbázisba
    public function saveMessage($email, $phone, $message) {
        $query = "INSERT INTO adminmessages (email, phone, message) VALUES (:email, :phone, :message)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':message', $message);

        return $stmt->execute();
    }

    // Minden üzenet lekérése az admin oldalhoz
    public function getAllMessages() {
        $query = "SELECT * FROM adminmessages ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
