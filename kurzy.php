<?php
require_once "db.php";
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    {
    $maxCena = $_GET["maxCena"] ?? "";
        if ($maxCena !== "")
        {
            $dotaz = $pdo->prepare("SELECT nazev, cena, misto FROM kurzy WHERE cena <= ?");
            $dotaz->execute([$maxCena]);
        }
        else
        {
            $dotaz = $pdo->query("SELECT * FROM kurzy");
        }
        $kurzy = $dotaz->fetchAll(PDO::FETCH_ASSOC);
    }

    if (isset($_POST['registrace']))
    {
    $kurzId = $_POST["kurzId"];
    $uzivatelId = $_POST["uzivatelId"];
    $dotaz = $pdo->prepare("insert into registrace (id_kurz, id_uzivatel) values ($kurzId, $uzivatelId)");
    $dotaz->execute();
    $dotaz = $pdo->prepare("update kurzy set misto = misto -1 where id = ($kurzId)");
    $dotaz->execute();
        $dotaz = $pdo->prepare("SELECT * FROM registrace WHERE id_uzivatel = ?");
        $dotaz->execute([$uzivatelId]);
        $_SESSION["registrace"] = $dotaz->fetchAll(PDO::FETCH_ASSOC);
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
            <?php if ($_SESSION['uzivatel']['jeAdmin'])
            {

            ?>
            <form action="novyKurz.php">
                <button type="submit">Přidat kurz</button>
            </form>
                <?php }?>
            <form action="kurzy.php" method="get">
                <label for="maxCena">Maximální cena:</label>
                <input type="number" id="maxCena" name="maxCena" min="0" required>
                <button type="submit">Vyhledat</button>
            </form>
            <form action="kurzy.php">
                <button type="submit">Všechny kurzy</button>
            </form>
        <?php

            foreach ($kurzy as $kurz) {

                ?>
                <article>
                    <h2><?php echo $kurz["nazev"]; ?></h2>
                    <?php
                    echo "Cena: " . $kurz["cena"] . " Kč<br>";
                    echo "Volná místa: " . $kurz["misto"];

                    if ($_SESSION['uzivatel']['jeAdmin'])
                    {
                    //modify kurz

                    }
                    if ($kurz["misto"] > 0) {
                        echo "<p class='volno'>Kurz je volný.</p>";
                        $kurzId = $kurz["id"];
                        $uzivatelId = $_SESSION["uzivatel"]["id"];
                        $found = false;

                        foreach ($_SESSION["registrace"] as $row) {
                            if ($row['id_kurz'] == $kurzId) {
                                $found = true;
                                break;
                            }
                        }
                        if (!$found ) {
                            if (!$_SESSION['uzivatel']['jeAdmin']) {
                                echo "<form method='post' action='kurzy.php' name = 'registrace' enctype='multipart/form-data'>
                                <input type='hidden' name='kurzId' value= '$kurzId'>
                                <input type='hidden' name='uzivatelId' value= '$uzivatelId'>
                                <input type='submit' name='registrace' value='zaregistrovat!'>
                                </form>";
                            }
                            else {
                                //delete kurz
                            }
                        }
                        else {
                            echo "<p class='plno'>uz tam jses.</p>";
                        }
                    }
                    else {
                        echo "<p class='plno'>Kurz je plný.</p>";
                    }
                    ?>
                </article>
    <?php
            }
    ?>
    </main>
    <footer>
        <p>©2026</p>
    </footer>
    </body>
    </html>