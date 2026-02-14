<?php
session_start();
require_once "../common.php";

try{
    $id = $_GET['id'];
    $query = "DELETE FROM `users` WHERE ID_user = $id";
    $sql = $pdo->prepare($query);
    $sql->execute();

    $_SESSION['alert'] = [
        'type' => 'success'
    ];

    header("Location: read.php");
    exit;
}catch(\Exception $e){
    echo "Erro ao Deletar usuário" . $e->getMessage();

    $_SESSION['alert'] = [
        'type' => 'error'
    ];
}
?>