<?php
require __DIR__ . '/vendor/autoload.php';

use App\Database;
use App\Crud;

// functie: update fiets
// auteur: Vul hier je naam in

// Maak Crud-object aan
$db = new Database();
$crud = new Crud($db);

// Test of id is meegegeven in de URL
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $row = $crud->getRecord($id);

    if (!$row) {
        echo "Geen fiets gevonden met ID $id<br>";
        exit;
    }
} else {
    echo "Geen id opgegeven<br>";
    exit;
}

// Test of er op de wijzig-knop is gedrukt 
if (isset($_POST['btn_wzg'])) {

    // Voeg id toe aan POST-array zodat updateRecord werkt
    $_POST['id'] = $id;

    // test of update gelukt is
    if ($crud->updateRecord($_POST)) {
        echo "<script>alert('Fiets is gewijzigd')</script>";
    } else {
        echo '<script>alert("Fiets is NIET gewijzigd")</script>';
    }

    // Herlaad de gegevens voor de vorm
    $row = $crud->getRecord($id);
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Wijzig Fiets</title>
</head>
<body>
  <h2>Wijzig Fiets</h2>
  <form method="post">
    
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>"><br>

    <label for="merk">Merk:</label>
    <input type="text" id="merk" name="merk" required value="<?php echo $row['merk']; ?>"><br>

    <label for="type">Type:</label>
    <input type="text" id="type" name="type" required value="<?php echo $row['type']; ?>"><br>

    <label for="prijs">Prijs:</label>
    <input type="number" id="prijs" name="prijs" required value="<?php echo $row['prijs']; ?>"><br>

    <button type="submit" name="btn_wzg">Wijzig</button>
  </form>
  <br><br>
  <a href='index.php'>Home</a>
</body>
</html>
