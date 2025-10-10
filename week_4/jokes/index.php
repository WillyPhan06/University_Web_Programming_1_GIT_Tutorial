<?php
try{
    $pdo = new PDO('mysql:host=localhost;dbname=abc;charset=utf8mb4', 'root', '');
    $sql = 'SELECT * FROM joke';
    $jokes = $pdo->query($sql);
    
} catch (PDOException $e){
    $error = "Unable to connect to the databse server: " . $e;
}

include 'templates/jokes.html.php';
?>