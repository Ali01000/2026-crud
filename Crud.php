<?php
declare(strict_types=1);

namespace App;

use PDO;
use PDOException;

class Crud
{
    private PDO $conn;
    private string $table;

    public function __construct(Database $db)
    {
        $this->conn = $db->connect();
        $this->table = CRUD_TABLE;
    }

    public function getFietsen(): array
    {
        $stmt = $this->conn->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll();
    }

    public function getRecord(int $id): array|false
    {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function insertRecord(array $data): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (merk, type, prijs) VALUES (:merk, :type, :prijs)");
        try {
            $stmt->execute([
                ':merk' => $data['merk'],
                ':type' => $data['type'],
                ':prijs' => $data['prijs']
            ]);
            return $stmt->rowCount() === 1;
        } catch (PDOException $e) {
            $this->sql_error($e, $data);
            return false;
        }
    }

    public function updateRecord(array $data): bool
    {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET merk=:merk, type=:type, prijs=:prijs WHERE id=:id");
        $stmt->execute([
            ':merk' => $data['merk'],
            ':type' => $data['type'],
            ':prijs' => $data['prijs'],
            ':id'   => $data['id']
        ]);
        return $stmt->rowCount() === 1;
    }

    public function deleteRecord(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=:id");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() === 1;
    }

    private function sql_error(PDOException $e, array $values): void
    {
        echo "<h2>SQL Foutmelding</h2>";
        echo "Fout: " . $e->getMessage() . "<br>";
        echo "Waarden: " . print_r($values, true);
    }
}
