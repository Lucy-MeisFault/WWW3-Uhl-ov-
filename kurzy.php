<?php
require_once "db.php";
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $maxCena = $_GET["maxCena"] ?? 0;
    $dotaz = $pdo->prepare("SELECT * FROM kurzy WHERE cena <= ?");
    $maxCena? $dotaz->execute([$maxCena]) : $dotaz->execute([PHP_INT_MAX]);
    $kurzy = $dotaz->fetchAll(PDO::FETCH_ASSOC);

    if (isset($_POST['registrace']))
    {
    $kurzId = $_POST["kurzId"];
    $uzivatelId = $_POST["uzivatelId"];
    $dotaz = $pdo->prepare("insert into registrace (id_kurz, id_uzivatel) values ($kurzId, $uzivatelId)");
    $dotaz->execute();
    $dotaz = $pdo->prepare("update kurzy set misto = misto -1 where id = ($kurzId)");
    $dotaz->execute();
    UpdateDB();
    }
    if (isset($_POST["upravitKurz"]))
    {
        $puvodniKurz = $_POST["puvodniKurz"];
        $nazev = $_POST["nazev"] || $puvodniKurz["nazev"];
        $cena = $_POST["cena"] || $puvodniKurz["cena"];
        $mista = $_POST["mista"] || $puvodniKurz["mista"];
        $id = $puvodniKurz['id'];
        $dotaz = $pdo->prepare("UPDATE kurzy SET nazev = $nazev, cena = $cena, mista = $mista WHERE id = $id");
        $dotaz->execute();
        UpdateDB();
    }
    if (isset($_POST["smazatKurz"]))
    {
        $id = $_POST["kurzId"] || "";
        $dotaz = $pdo->prepare("DELETE FROM kurzy WHERE id = $id");
        UpdateDB();
    }
    function UpdateDB(): void
    {
        $id = $_SESSION['uzivatel']['id'];
        $dotaz = ($_SESSION['uzivatel']['jeAdmin']) ? $pdo->prepare("select * from registrace") : $pdo->prepare("select * from registrace where id_uzivatel = $id");
        $dotaz->execute();
        unset($_SESSION['registrace']);
        $_SESSION["registrace"] = $dotaz->fetchAll(PDO::FETCH_ASSOC);
        $dotaz = $pdo->prepare("select * from kurzy");
        global $kurzy;
        unset($kurzy);
        $kurzy = $dotaz->fetchAll(PDO::FETCH_ASSOC);
        header("Location: kurzy.php");
        exit;
    }
?>

<!doctype html>
    <html lang="cs">
    <head>
        <meta charset="UTF-8">

        <title>Nabídka kurzů</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header>
            <img src="img/logo.png" alt="logo" width="150" height="150">
            <h1>Nabídka kurzů</h1>
            <a href="index.php">Odhlásit se</a>
        </header>
        <main>
            <form action="kurzy.php" method="get">
                <label for="maxCena">Maximální cena:</label>
                <input type="number" id="maxCena" name="maxCena" min="0" required>
                <button type="submit">Vyhledat</button>
            </form>
            <form action="kurzy.php">
                <button type="submit">Všechny kurzy</button>
            </form>
        <?php
            if ($_SESSION['uzivatel']['jeAdmin'])
            {
            echo "
                <form action=novyKurz.php>
                <button type='submit'>Přidat kurz</button>
                </form>";
            }
            foreach ($kurzy as $kurz)
            {
                $nazev = $kurz["nazev"];
                $cena = $kurz["cena"];
                $misto = $kurz["misto"];
                $kurzId = $kurz["id"];
                $uzivatelId = $_SESSION["uzivatel"]["id"];
                $prihlasen = false;
                foreach ($_SESSION["registrace"] as $row)
                    if ($row['id_kurz'] == $kurzId)
                        $prihlasen = true;

                echo "
                <article> <h2>$nazev</h2>
                <p>Cena: $cena Kč</p>
                <p>Volná místa: $misto</p>
                ";

                if (!$_SESSION['uzivatel']['jeAdmin']) //user view
                {
                if (!$prihlasen)
                    {
                        echo "
                    <form method='post' action='kurzy.php' name = 'registrace' enctype='multipart/form-data'>
                    <input type='hidden' name='kurzId' value= '$kurzId'>
                    <input type='hidden' name='uzivatelId' value= '$uzivatelId'>
                    <input type='submit' name='registrace' value='zaregistrovat!'>
                    </form>";

                        if ($kurz["misto"] > 0)
                            echo "<p class='volno'>Kurz je volný.</p>";
                        else
                            echo "<p class='plno'>Kurz je plny</p>";
                    }
                    else
                        echo "<p class='plno'>Uz tam jses</p>";
                }
                else //admin view
                {
                    echo "
                    <form action='kurzy.php' method='post' name = 'upravitKurz' enctype='multipart/form-data'>
                    <label for='nazev'>Název kurzu:</label>
                    <input type='text' id='nazev' name='nazev'>
                    <label for='cena'>Cena:</label>
                    <input type='number' id='cena' name='cena' min=0>
                    <label for='mista'>Volná místa:</label>
                    <input type='number' id='mista' name='mista' min=0>
                    <button type='submit'>Upravit</button>
                    <input type='hidden' value=$kurz name='puvodniKurz' id='puvodniKurz'>
                    </form>";
                    if (!$prihlasen) //delete if no registrations for kurz
                        echo "
                        <form action='kurzy.php' method='post' name = 'smazatKurz' enctype='multipart/form-data'>
                        <button type='submit'>Smazat</button>
                        <input type='hidden' value=$kurz>
                        </form>";
                }
            echo "</article>";
            }
            ?>

    </main>
    <footer>
        <p>©2026</p>
    </footer>
    </body>
    </html>