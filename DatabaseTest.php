<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Database;

final class DatabaseTest extends TestCase
{
    public function testConnectCreatesPdoAndCanQuerySqliteMemory(): void
    {
        $db = new Database(['dsn' => 'sqlite::memory:']);
        $pdo = $db->connect();
        $this->assertInstanceOf(PDO::class, $pdo);

        // Create table and insert sample data
        $pdo->exec('CREATE TABLE fiets (id INTEGER PRIMARY KEY, merk TEXT, type TEXT, prijs INTEGER)');
        $pdo->exec("INSERT INTO fiets (merk, type, prijs) VALUES ('Gazelle','Stadsfiets', 499)");

        $stmt = $pdo->query('SELECT * FROM fiets');
        $row = $stmt->fetch();

        $this->assertEquals('Gazelle', $row['merk']);
        $this->assertEquals(499, $row['prijs']);
    }
}
