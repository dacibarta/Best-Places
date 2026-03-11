<?php 
require_once 'include/Database.php';
class UserModel {
    private $conn;
    private $table_name = 'users'; // A felhasználók táblája az adatbázisban

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Felhasználó ellenőrzés bejelentkezéskor
    public function checkUser($username, $password) {
        $query = "SELECT id, username, password, isadmin FROM " . $this->table_name . " WHERE username = :username LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user; // Ha van felhasználó és a jelszó helyes
        }

        return false; // Ha nem található vagy hibás a jelszó
    }

    // Felhasználó hozzáadása
    public function createUser($username, $password, $email) {
        // Ellenőrizzük, hogy az email már létezik-e
        if ($this->emailExists($email)) {
            throw new Exception("A megadott email cím már létezik: " . htmlspecialchars($email));
        }
    
        $query = "INSERT INTO " . $this->table_name . " (username, password, email) VALUES (:username, :password, :email)";
        $stmt = $this->conn->prepare($query);
    
        // Hasherjük a jelszót a biztonságos tároláshoz
        $password_hash = password_hash($password, PASSWORD_BCRYPT);
    
        // Paraméterek bindelése
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password_hash);
        $stmt->bindParam(':email', $email);
    
        // A végrehajtás
        if ($stmt->execute()) {
            return true;
        }
    
        return false;
    }
    public function emailExists($email) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->rowCount() > 0; // Igaz, ha már létezik az email
    }
    
    

    // Ellenőrizzük, hogy létezik-e már a felhasználó
    public function userExists($username) {
        $query = "SELECT id FROM " . $this->table_name . " WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
}
