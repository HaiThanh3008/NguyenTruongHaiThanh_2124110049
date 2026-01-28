<?php
// Always load config from project root (avoid relative-path issues)
require_once dirname(__DIR__, 2) . '/config.php';
class Database
{
    private $conn;
    public function __construct()
    {
        $this->connect();
    }
    private function connect()
    {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($this->conn->connect_error) {
            die("Ket noi that bai: " . $this->conn->connect_error); 
        }
        //Thiet lap charset UTF-8
        $this->conn->set_charset("utf8mb4");
    }
public function getConnection()
    {
        return $this->conn;
    }
public function close()
    {
        if ($this->conn) {
        $this->conn->close();
        }
    }
}
