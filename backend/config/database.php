<?php
class Database {
    private $host = "localhost";
    private $db_name = "e_commerce_db";
    private $username = "postgres";
    private $password;
    public $conn;

    public function getConnection() {
        $this->conn = null;
        $this->password = getenv('DB_PASSWORD') ?: 'mrdata@123'; // Tumia environment variable au fallback
        try {
            $this->conn = new PDO("pgsql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo json_encode(["error" => "Connection error: " . $exception->getMessage()]);
            exit;
        }
        return $this->conn;
    }
}
?>
