<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/config.php';

use App\Database;
use App\Crud;

$db = new Database();
$crud = new Crud($db);

// Verwerken van POST acties
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $crud->insertRecord($_POST);
    } elseif (isset($_POST['update'])) {
        $crud->updateRecord($_POST);
    }
}

// Haal alle fietsen op
$fietsen = $crud->getFietsen();
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>CRUD Fietsen</title>
    <style>
        table { border-collapse: collapse; width: 90%; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        input[type=text], input[type=number] { width: 100px; }
        form { margin: 0; }
    </style>
</head>
<body>
<h1>CRUD Fietsen</h1>

<h2>Nieuwe fiets toevoegen</h2>
<form method="post">
    <input type="text" name="merk" placeholder="Merk" required>
    <input type="text" name="type" placeholder="Type" required>
    <input type="number" step="0.01" name="prijs" placeholder="Prijs" required>
    <button type="submit" name="add">Toevoegen</button>
</form>

<h2>Fietsenlijst</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Merk</th>
        <th>Type</th>
        <th>Prijs</th>
        <th colspan="2">Acties</th>
    </tr>
    <?php foreach ($fietsen as $fiets): ?>
    <tr>
        <td><?= $fiets['id'] ?></td>

        <!-- Inline update form -->
        <form method="post">
            <input type="hidden" name="id" value="<?= $fiets['id'] ?>">
            <td><input type="text" name="merk" value="<?= htmlspecialchars($fiets['merk']) ?>" required></td>
            <td><input type="text" name="type" value="<?= htmlspecialchars($fiets['type']) ?>" required></td>
            <td><input type="number" step="0.01" name="prijs" value="<?= $fiets['prijs'] ?>" required></td>
            <td><button type="submit" name="update">Bijwerken</button></td>
        </form>

        <!-- Verwijderen -->
        <td>
            <form method="get" action="delete.php">
                <input type="hidden" name="id" value="<?= $fiets['id'] ?>">
                <button type="submit">Verwijderen</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
