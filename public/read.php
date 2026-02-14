<?php
require_once "../common.php";
session_start();
use App\Models\User;

$query = "SELECT * FROM `users`";
$sql = $pdo->prepare($query);
$sql->execute();

$users = $sql->fetchAll(\PDO::FETCH_CLASS, User::class);
?>

<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=2.0">
    <title>Read</title>
</head>
<body>
    <div class="container">
        <div class="row row justify-content-center align-items-center">
            <h1 class="text-center mt-4 mb-4">Read</h1>
            <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Telefone</th>
                            <th class="text-end">Ações</th> </tr>
                    </thead>
                    <tbody>
                        <?php if (count($users) > 0): ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <th scope="row"><?= $user->getID() ?></th>
                                    <td><?= $user->getUserName() ?></td>
                                    <td><?= $user->getUserEmail() ?></td>
                                    <td><?= $user->getUserPhone() ?></td>
                                    
                                    <td class="text-end">
                                        <a href="update.php?id=<?= $user->getID() ?>" class="btn btn-warning btn-sm text-light">Editar</a>
                                        <a href="../actions/delete.php?= $user->getID() ?>" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza?')">Deletar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Nenhum registro encontrado.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
        </div>
    </div>
</body>
</html>
