<?php
session_start();
$chyba = "";
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jmeno = $_POST["username"] ?? "";
    $heslo = $_POST["password"] ?? "";

    if(is_string($jmeno) && is_string($heslo)) {
        $dotaz = $pdo->prepare("SELECT * FROM ucty WHERE jmeno = ?");

        $dotaz->execute([$jmeno]);
        $uzivatel = $dotaz->fetch(PDO::FETCH_ASSOC);
        if(password_verify($heslo, $uzivatel["heslo"] )){
            $_SESSION["uzivatel"] = $uzivatel;
            $temp = $uzivatel["id"];
            $dotaz = ($_SESSION['uzivatel']['jeAdmin']) ? $pdo->prepare("select * from registrace") : $pdo->prepare("select * from registrace where id_uzivatel = $temp");
            $dotaz->execute();
            $_SESSION["registrace"] = $dotaz->fetchAll(PDO::FETCH_ASSOC);
            header("Location: kurzy.php");
            exit;
        }
    }
    $chyba="Neplatné přihlášení";
}
?>
<!doctype html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body class="login">
<header>
    <img src="img/logo.png" alt="logo" width="150" height="150">
    <h1>Nabídka kurzů</h1>
</header>
<main>
    <h1>Přihlášení</h1>
    <?php
    if(isset($_SESSION["zprava"])):
    ?>
    <p><?php $_SESSION["zprava"];?></p>
    <?php endif; ?>
    <p><?php echo $chyba ?></p>
    <form method="post">
        <label for="username">Uživatelské jméno:</label>
        <input name="username" id="username" required>
        <label for="password">Heslo:</label>
        <input name="password" type="password" required>
        <button type="submit">Přihlásit se</button>
    </form>
    <a href="registrovat.php">Registrace</a>
</main>
<footer>
    <p>©2026</p>
</footer>
</body>
</html>
