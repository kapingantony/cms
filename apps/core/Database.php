<?php
class Database
{
    private static $instance = null;
    private $connection;

    // Database credentials (from config)
    private $host;
    private $dbname;
    private $username;
    private $password;

    // Constructor is private (Singleton pattern)
    private function __construct()
    {
        $config = require __DIR__ . '/../config/database.php';

        $this->host     = $config['host'];
        $this->dbname   = $config['cms'];
        $this->username = $config['root'];
        $this->password = $config[''];

        try {
            $this->connection = new PDO(
                "mysql:host={$this->host};cms={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    // Get single instance
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Get PDO connection
    public function getConnection()
    {
        return $this->connection;
    }
}
