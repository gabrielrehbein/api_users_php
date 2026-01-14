<?php

namespace App\db;

use PDOException;
use PDO;

class Connection
{
    private string $host;
    private string $port;
    private string $name;
    private string $user;
    private string $password;

    private PDO $pdo;

    public function __construct()
    {
        $this->host = getenv("DB_HOST") ?: "localhost";
        $this->port = getenv("DB_PORT") ?: "5432";
        $this->name = getenv("DB_NAME") ?: "users";
        $this->user = getenv("DB_USER") ?: "postgres";
        $this->password = getenv("DB_PASSWORD") ?: "gabi445";

        $this->connect();
    }

    public function connect(){
        try{
            $dns = "pgsql:host={$this->host};port={$this->port};dbname={$this->name}";
            $this->pdo = new PDO($dns, $this->user, $this->password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        catch (PDOException $e) {
            throw new PDOException(
                "Database connection error",
                (int) $e->getCode(),
                $e
            );
        }
    }



    public function getPdo(): PDO{
        return $this->pdo;
    }
}