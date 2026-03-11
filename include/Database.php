<?php
class Database
{
    private $host = 'localhost';       // Adatbázis szerver
    private $db_name = 'bestplaces';      // Adatbázis neve
    private $username = 'root';        // Felhasználónév
    private $password = '';            // Jelszó
    private $conn;

    public function getConnection()
    {
        $this->conn = null;

        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
