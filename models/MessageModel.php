<?php
// models/MessageModel.php

require_once 'include/Database.php';

class MessageModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    // Üzenet mentése az üzenőfalra
    public function saveWallMessage($user_id, $message) {
        $query = "INSERT INTO messages (user_id, message) VALUES (:user_id, :message)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':message', $message);

        return $stmt->execute();
    }

    // Az összes üzenet lekérése az üzenőfalra
    public function getAllWallMessages() {
        $query = "
            SELECT messages.message, messages.created_at, users.username 
            FROM messages 
            JOIN users ON messages.user_id = users.id 
            ORDER BY messages.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
