<?php
$dsn = 'mysql:host=localhost;dbname=vitos_pizza1;charset=utf8';
$username = 'Martina_Nikoloska';
$password = '1397';

try {
    // Create PDO connection
    $pdo = new PDO($dsn, $username, $password);
    // Set error mode to exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Handle any connection or query errors
    echo 'Connection error: ' . $e->getMessage();
}
?>