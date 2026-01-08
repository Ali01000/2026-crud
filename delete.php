<?php
require __DIR__ . '/../vendor/autoload.php'; // <-- correct pad naar vendor
require __DIR__ . '/config.php';

use App\Database;
use App\Crud;

$db = new Database();
$crud = new Crud($db);

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $crud->deleteRecord($id);
}

header("Location: index.php");
exit;
