<?php
require_once "db.php";
    if (session_status() === PHP_SESSION_NONE)
        session_start();




    if(isset($_GET["filtr"]))
    {
        //todoooo add searching by name
        $maxCena = $_GET["maxCena"] ?? 0;
        $jmeno = $_GET["jmeno"] ?? "";
        $dotaz = $pdo->prepare("SELECT * FROM kurzy WHERE cena <= ?");
        $maxCena? $dotaz->execute([$maxCena]) : $dotaz->execute([PHP_INT_MAX]);
        $_SESSION["kurzy"] = $dotaz->fetchAll(PDO::FETCH_ASSOC);
    }
    if (isset($_POST['registrace']))
    {
        $kurzId = $_POST["kurzId"];
        $uzivatelId = $_POST["uzivatelId"];
        $dotaz = $pdo->prepare("INSERT INTO registrace (id_kurz, id_uzivatel) VALUES (?, ?)");
        $dotaz->execute([$kurzId, $uzivatelId]);
        $dotaz = $pdo->prepare("UPDATE kurzy SET misto = misto - 1 WHERE id = ?");
        $dotaz->execute([$kurzId]);
        UpdateDB();
    }
    if (isset($_POST["upravitKurz"]))
    {
        $puvodniKurz = json_decode($_POST["puvodniKurz"], true);
        $nazev = $_POST["nazev"] ?? $puvodniKurz["nazev"];
        $cena = $_POST["cena"] ?? $puvodniKurz["cena"];
        $misto = $_POST["misto"] ?? $puvodniKurz["misto"];
        $id = $puvodniKurz['id'];
        $dotaz = $pdo->prepare("UPDATE kurzy SET nazev = ?, cena = ?, misto = ? WHERE id = ?");
        $dotaz->execute([$nazev, $cena, $misto, $id]);
        UpdateDB();
    }
    if (isset($_POST["smazatKurz"]))
    {
        $id = $_POST["kurzId"];
        $dotaz = $pdo->prepare("DELETE FROM kurzy WHERE id = ?");
        $dotaz->execute([$id]);
        UpdateDB();
    }
    function UpdateDB(): void
    {
        global $pdo;
        if ($_SESSION['uzivatel']['jeAdmin'])
        {
            $dotaz = $pdo->prepare("select * from registrace");
            $dotaz->execute();
        }
        else
        {
            $dotaz = $pdo->prepare("select * from registrace where id_uzivatel = ?");
            $dotaz->execute([$_SESSION['uzivatel']['id']]);
        }

        $_SESSION["registrace"] = $dotaz->fetchAll(PDO::FETCH_ASSOC);
        $dotaz = $pdo->prepare("select * from kurzy");
        $dotaz->execute();
        $_SESSION["kurzy"] = $dotaz->fetchAll(PDO::FETCH_ASSOC);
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
            <a href="seznam.php"> Moje kurzy</a> <!-- todooooo actually make that -->
        </header>
        <main>
            <form action="kurzy.php" method="get" >
                <label for="maxCena">Maximální cena:</label>
                <input type="number" id="maxCena" name="maxCena" min="0">
                <label for="jmeno">Hledane Jmeno:</label>
                <input type="text" id="jmeno" name="jmeno">
                <button type="submit" name="filtr">Vyhledat</button>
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
            foreach ($_SESSION["kurzy"] as $kurz)
            {

                $nazev = $kurz["nazev"];
                $cena = $kurz["cena"];
                $misto = $kurz["misto"];
                $kurzId = $kurz["id"];
                $kurz = json_encode($kurz); //i hate php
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

                        if ($misto > 0)
                            echo "<p class='volno'>Kurz je volný.</p>";
                        else
                            echo "<p class='plno'>Kurz je plny</p>";
                    }
                    else
                        echo "<p class='plno'>Do kurzu již jste přihlášeni.</p>";
                }
                else //admin view
                {
                    echo "
                    <form action='kurzy.php' method='post'>
                    <label for='nazev'>Název kurzu:</label>
                    <input type='text' id='nazev' name='nazev'>
                    <label for='cena'>Cena:</label>
                    <input type='number' id='cena' name='cena' min=0>
                    <label for='misto'>Volná místa:</label>
                    <input type='number' id='misto' name='misto' min=0>
                    <button type='submit' name = 'upravitKurz'>Upravit</button>
                    <input type='hidden' value=$kurz name='puvodniKurz' id='puvodniKurz'>
                    </form>";
                    if (!$prihlasen) //delete if no registrations for kurz
                        echo "
                        <form action='kurzy.php' method='post'>
                        <button type='submit' name='smazatKurz'>Smazat</button>
                        <input type='hidden' name='kurzId' value=$kurzId>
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