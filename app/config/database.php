<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "jobtracker";

    private static $instance = null; // singleton instance
    public $conn;

    // =========================
    // Constructor
    // =========================
    private function __construct()
    {
        $this->connect();
    }

    // =========================
    // Connect to database
    // =========================
    private function connect()
    {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->dbname
        );

        if ($this->conn->connect_error) {
            die("Database connection failed: " . $this->conn->connect_error);
        }
    }

    // =========================
    // Get instance (singleton)
    // =========================
    public static function getInstance()
    {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection()
    {
        return $this->conn;
    }

}
