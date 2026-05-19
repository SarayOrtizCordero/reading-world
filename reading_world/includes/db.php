<?php
    $host = 'localhost';
    $dbname = 'reading_world';
    $user = 'root';
    $pass = '';
    $port = '3306';

    try {
        $conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $user, $pass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Error en la conexión: " . $e->getMessage());
    }
?>
