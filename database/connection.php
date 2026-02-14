<?php
$dbname = 'crudpdo';
$host = 'localhost';
$user = 'root';
$pass = '';

try{
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass);
}catch(PDOException $e){
    error_log($e->getMessage()); 
    exit("Erro ao conectar ao banco de dados. Por favor, tente mais tarde.");
}

?>