<?php
session_start();
require_once "../common.php";

use App\Models\User;

try{
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])){
        $userName  = trim((string) $_POST['userName']);
        $userPhone = trim((string) $_POST['userPhone']);
        $userEmail = trim((string) $_POST['userEmail']);

        $newUser = new User(
            $userName,
            $userPhone,
            $userEmail
        );

        $query = "INSERT INTO users (userName, userPhone, userEmail) VALUES (:name, :phone, :email)";

        $sql = $pdo->prepare($query);
        $sql->bindParam(':name',  $newUser->getUserName());
        $sql->bindParam(':phone', $newUser->getUserPhone());
        $sql->bindParam(':email', $newUser->getUserEmail());
        $sql->execute();

        $_SESSION['alert'] = [
            'type' => 'success'
        ];

        header("Location: ../public/create.php");
        exit;
    }
}catch(\Exception $e){
    $_SESSION['alert'] = [
        'type' => 'error'
    ];

    header("Location: ../public/create.php");
    exit;
}