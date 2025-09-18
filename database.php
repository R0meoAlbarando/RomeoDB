<?php
class Database {
    private $host = 'localhost';
    private $username = 'root';  // Change this to your MySQL username
    private $password = '';      // Change this to your MySQL password
    private $dbname = 'noteit_db';
    
    public $conn;

    public function __construct() {
        // Create connection
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->dbname);

        // Check connection
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    public function closeConnection() {
        $this->conn->close();
    }
}