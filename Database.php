<?php
declare(strict_types=1);

namespace App;

use PDO;
use PDOException;

class Database
{
    private ?PDO $connection = null;

    public function connect(): PDO
    {
        if ($this->connection instanceof PDO) return $this->connection;

        $dsn = 'mysql:host=' . SERVERNAME . ';dbname=' . DATABASE;

        try {
            $this->connection = new PDO($dsn, USERNAME, PASSWORD, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            return $this->connection;
        } catch (PDOException $e) {
            die("Databasefout: " . $e->getMessage());
        }
    }
}
