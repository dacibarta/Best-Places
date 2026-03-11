<?php
// models/PlaceModel.php

require_once 'include/Database.php';

class PlaceModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    
    // Hely mentése
    public function savePlace($user_id, $name, $address, $image) {
        $query = "INSERT INTO places (user_id, name, address, image) VALUES (:user_id, :name, :address, :image)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':image', $image);

        return $stmt->execute();
    }

    // Összes hely lekérdezése
    public function getAllPlaces() {
        $query = "
            SELECT places.name, places.address, places.image, places.created_at, users.username 
            FROM places 
            JOIN users ON places.user_id = users.id 
            ORDER BY places.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
