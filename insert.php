<?php
require __DIR__ . '/vendor/autoload.php';

use App\Database;
use App\Crud;

// functie: formulier en database insert fiets
// auteur: Vul hier je naam in

// Maak Crud-object aan
$db = new Database();
$crud = new Crud($db);

echo "<h1>Insert Fiets</h1>";

// Test of er op de insert-knop is gedrukt 
if (isset($_POST['btn_ins'])) {

    // test of insert gelukt is
    if ($crud->insertRecord($_POST)) {
        echo "<script>alert('Fiets is toegevoegd')</script>";
    }
    // Foutmelding wordt al geprint in insertRecord() via sql_error
}
?>

<html>
<body>
    <form method="post">

        <label for="merk">Merk:</label>
        <input type="text" id="merk" name="merk" required><br>

        <label for="type">Type:</label>
        <input type="text" id="type" name="type" required><br>

        <label for="prijs">Prijs:</label>
        <input type="number" id="prijs" name="prijs" required><br>

        <button type="submit" name="btn_ins">Insert</button>
    </form>
    
    <br><br>
    <a href='index.php'>Home</a>
</body>
</html>
