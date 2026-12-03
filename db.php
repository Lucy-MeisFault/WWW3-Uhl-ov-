<?php
try {
     $pdo = new PDO('mysql:host=127.0.0.1;dbname=kurzy3B;charset=utf8',
        'root',
        '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    exit("Kurzy se nepodařilo načíst z databáze.");
}
