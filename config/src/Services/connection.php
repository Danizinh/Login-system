<?php

class Database 
{
    private string $host;
    private string $username;
    private string $pass;
    private string $dbname;
    private ?PDO $pdo= null;

    public function __construct(){

    $this->host = "localhost";
    $this->username = "root";
    $this->pass = "mysql321";
    $this->dbname = "information_system";

   try {
            $dsn = $dsn = "mysql:dbname={$this->dbname};host={$this->host};charset=utf8mb4";
            $this->pdo = new PDO($dsn, $this->username, $this->pass,[
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, 
            ]);       
            } catch (PDOException $e) {
            error_log('[Database] Connection failed'.$e->getMessage());
            throw new RuntimeException("Não foi possível ligar a base de dados");
        }
    }
    public function getConnection(): ?PDO
        {
        return $this->pdo;
    }

    public function getHost():string
    {
        return $this->host;
    }
    public function getdbname():string
{
    return $this->dbname;
}
}