<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use PHPUnit\Framework\TestCase;
use App\Database;
use App\Crud;

final class CrudTest extends TestCase
{
    private Database $db;
    private Crud $crud;

    protected function setUp(): void
    {
        if (!defined('CRUD_TABLE')) {
            define('CRUD_TABLE', 'fiets');
        }

        $this->db = new Database(['dsn' => 'sqlite::memory:']);
        $pdo = $this->db->connect();
        $pdo->exec('CREATE TABLE fiets (id INTEGER PRIMARY KEY AUTOINCREMENT, merk TEXT, type TEXT, prijs INTEGER)');

        $this->crud = new Crud($this->db);
    }

    public function testInsertGetUpdateAndDeleteRecord(): void
    {
        $post = ['merk' => 'Koga', 'type' => 'Race', 'prijs' => 1200];
        $this->assertTrue($this->crud->insertRecord($post));

        $all = $this->crud->getData('fiets');
        $this->assertCount(1, $all);
        $this->assertEquals('Koga', $all[0]['merk']);

        $record = $this->crud->getRecord(1);
        $this->assertNotFalse($record);
        $this->assertEquals('Koga', $record['merk']);

        // update
        $row = ['id' => 1, 'merk' => 'Koga', 'type' => 'Race', 'prijs' => 1300];
        $this->assertTrue($this->crud->updateRecord($row));

        $rec2 = $this->crud->getRecord(1);
        $this->assertEquals(1300, $rec2['prijs']);

        // delete
        $this->assertTrue($this->crud->deleteRecord(1));
        $this->assertCount(0, $this->crud->getData('fiets'));
    }
}
