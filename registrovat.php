<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "db.php";
$chyba = "";


if($_SERVER["REQUEST_METHOD"] == "POST"){
    $jmeno = $_POST["username"] ?? "";
    $heslo = $_POST["password"] ?? "";
    $heslo2 = $_POST["password2"] ?? "";

    $dotaz = $pdo->prepare("SELECT * FROM ucty WHERE jmeno = ? AND heslo = ?");
    $dotaz->execute([$jmeno, $heslo]);
    $uzivatel = $dotaz->fetch(PDO::FETCH_ASSOC);

    if(!is_string($jmeno) || !is_string($heslo) || !is_string($heslo2)) {
        $chyba = "Vyplňte platné údaje";
    }elseif($uzivatel != null){
        $chyba = "Uživatel s tímto jménem již existuje.";
    }elseif (strlen($heslo) < 8 || strlen($heslo) > 72) {
        $chyba = "Heslo má neplatnou délku";
    }elseif ($heslo != $heslo2){
        $chyba = "Hesla se neshodují";
    }else{
        $hash = password_hash($heslo, PASSWORD_BCRYPT);
        try {
            $dotaz = $pdo->prepare("INSERT INTO ucty(jmeno, heslo) VALUES (?,?)");
            $dotaz->execute([$jmeno, $hash]);
            $_SESSION["zprava"] = "Nyní se již můžete přihlásit.";
            header("Location: index.php");
            exit;
        }catch (Exception $e){
            $chyba = "Chyba databáze.";
        }
    }
}

?>

<!doctype html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Registrace</title>

    <link rel="stylesheet" href="style.css">
</head>
<body class="login">
<header>
    <img src="img/logo.png" alt="logo" height="150px">
    <h1>Registrace</h1>
</header>
<main>
    <h1>Registrace</h1>

    <p><?= $chyba ?></p>

    <form  method="post">
        <label for="username">Uživatelské jméno</label>
        <input type="text" name="username" id="username" required>

        <label for="password">Heslo</label>
        <input type="password" name="password" id="password" required>
        <label for="password2">Znovu heslo</label>
        <input type="password" name="password2" id="password2" required>

        <button type="submit">Registrovat</button>
    </form>
    <a href="index.php">Přihlásit se</a>
</main>
</body>
</html>