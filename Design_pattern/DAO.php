<?php
class DAO {
    private $host = 'localhost';
    private $db = 'your_database';
    private $user = 'your_username';
    private $pass = 'your_password';
    private $connection;

    public function __construct() {
        $this->connection = new mysqli($this->host, $this->user, $this->pass, $this->db);
        if ($this->connection->connect_error) {
            die("Connection failed: " . $this->connection->connect_error);
        }
    }

    public function getConnection() {
        return $this->connection;
    }

    public function closeConnection() {
        $this->connection->close();
    }
}
?>