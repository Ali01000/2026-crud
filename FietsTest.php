<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Database;
use App\Fiets;

final class FietsTest extends TestCase
{
    private Database $db;

    protected function setUp(): void
    {
        // Ensure CRUD_TABLE constant is defined for the tests
        if (!defined('CRUD_TABLE')) {
            define('CRUD_TABLE', 'fiets');
        }

        $this->db = new Database(['dsn' => 'sqlite::memory:']);
        $pdo = $this->db->connect();
        $pdo->exec('CREATE TABLE fiets (id INTEGER PRIMARY KEY AUTOINCREMENT, merk TEXT, type TEXT, prijs INTEGER)');
    }

    public function testCreateAndReadAndUpdateAndDelete(): void
    {
        // Create
        $fiets = new Fiets($this->db, 'Batavus', 'Stadsfiets', 350);
        $this->assertTrue($fiets->create());

        // Read
        $f2 = new Fiets($this->db, '', '', 0);
        $this->assertTrue($f2->read(1));
        $this->assertEquals('Batavus', $f2->getMerk());
        $this->assertEquals(350, $f2->getPrijs());

        // Update (create a new object representing the updated values with same id)
        $updated = new Fiets($this->db, 'Gazelle', 'Tour', 499, 1);
        $this->assertTrue($updated->update());

        $check = new Fiets($this->db, '', '', 0);
        $this->assertTrue($check->read(1));
        $this->assertEquals('Gazelle', $check->getMerk());
        $this->assertEquals(499, $check->getPrijs());

        // Delete
        $todelete = new Fiets($this->db, '', '', 0, 1);
        $todelete->delete();

        $pdo = $this->db->connect();
        $stmt = $pdo->query('SELECT COUNT(*) as c FROM fiets');
        $row = $stmt->fetch();
        $this->assertEquals(0, (int)$row['c']);
    }
}
