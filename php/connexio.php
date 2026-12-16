<?php

$servidor = "localhost";
$base_dades = "nba_top75";
$usuari = "root";
$contrasenya = "";

try {
    $connexio = new PDO(
        "mysql:host=$servidor;dbname=$base_dades;charset=utf8mb4",
        $usuari,
        $contrasenya
    );

    $connexio->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Error de connexió: " . $e->getMessage());
}

?>