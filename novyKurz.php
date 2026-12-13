<?php
require_once "db.php";
    if (session_status() === PHP_SESSION_NONE)
        session_start();
    if ($_SESSION['uzivatel']['jeAdmin'])
    {
    if (isset($_GET["nazev"], $_GET["cena"], $_GET["mista"])) {

        $nazev = $_GET["nazev"];
        $cena = $_GET["cena"];
        $mista = $_GET["mista"];

        $sql = "INSERT INTO kurzy (nazev, cena, misto) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        $stmt->execute([$nazev, $cena, $mista]);

        header("Location: kurzy.php");
        exit;
    }

?>

<!doctype html>
<html lang="cs">
<head>
    <meta charset="UTF-8">

    <title>Přidat kurz</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <img src="img/logo.png" alt="logo" width="150" height="150">
    <h1>Přidat kurz</h1>
</header>
<main>
    <form action="novyKurz.php" method="get">
        <label for="nazev">Název kurzu:</label>
        <input type="text" id="nazev" name="nazev" required>

        <label for="cena">Cena:</label>
        <input type="number" id="cena" name="cena" min="0" required>

        <label for="mista">Volná místa:</label>
        <input type="number" id="mista" name="mista" min="0" required>

        <button type="submit">Přidat</button>
    </form>

    <form action="kurzy.php">
        <button type="submit">Zpět na nabídku kurzů</button>
    </form>

</main>
<footer>
    <p>©2026</p>
</footer>
</body>
</html>
 <?php
    }
    ?>


