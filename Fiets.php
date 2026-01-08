<?php
declare(strict_types=1);

namespace App;

use PDO;

class Fiets
{
    private ?int $id;
    private string $merk;
    private string $type;
    private int $prijs;

    private Database $db;

    public function __construct(Database $db, string $merk, string $type, int $prijs, ?int $id = null)
    {
        $this->db = $db;
        $this->merk = $merk;
        $this->type = $type;
        $this->prijs = $prijs;
        $this->id = $id;
    }

    public function create(): bool
    {
        $conn = $this->db->connect();
        $stmt = $conn->prepare("INSERT INTO " . CRUD_TABLE . " (merk, type, prijs) VALUES (:merk, :type, :prijs)");
        return $stmt->execute([
            ':merk' => $this->merk,
            ':type' => $this->type,
            ':prijs' => $this->prijs
        ]);
    }

    public function read(int $id): bool
    {
        $conn = $this->db->connect();
        $stmt = $conn->prepare("SELECT * FROM " . CRUD_TABLE . " WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            $this->id = (int)$result['id'];
            $this->merk = $result['merk'];
            $this->type = $result['type'];
            $this->prijs = (int)$result['prijs'];
            return true;
        }
        return false;
    }

    public function update(): bool
    {
        if ($this->id === null) return false;

        $conn = $this->db->connect();
        $stmt = $conn->prepare("UPDATE " . CRUD_TABLE . " SET merk = :merk, type = :type, prijs = :prijs WHERE id = :id");
        return $stmt->execute([
            ':merk' => $this->merk,
            ':type' => $this->type,
            ':prijs' => $this->prijs,
            ':id' => $this->id
        ]);
    }

    public function delete(): void
    {
        if ($this->id === null) return;

        $conn = $this->db->connect();
        $stmt = $conn->prepare("DELETE FROM " . CRUD_TABLE . " WHERE id = :id");
        $stmt->execute([':id' => $this->id]);
        $this->id = null;
    }

    // getters
    public function getId(): ?int { return $this->id; }
    public function getMerk(): string { return $this->merk; }
    public function getType(): string { return $this->type; }
    public function getPrijs(): int { return $this->prijs; }
}
