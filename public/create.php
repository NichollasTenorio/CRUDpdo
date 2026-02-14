<?php
session_start();

require_once "../common.php";
?>
<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <h1 class="text-center mt-4">Cadastro CRUD</h1>
            <div class="col-4 shadow p-3 mb-5 bg-body-tertiary rounded mt-4">
                <form action="../actions/create.php" method="post">
                    <label for="">Nome de Usuário</label>
                    <br>
                    <input type="text" name="userName" id="" class="form-control" placeholder="Insira seu nome" required>
                    <br><br>
                    <label for="">Telefone de Usuário</label>
                    <br>
                    <input type="number" name="userPhone" id="" class="form-control" placeholder="Insira seu Telefone" required>
                    <br><br>
                    <label for="">Email de Usuário</label>
                    <br>
                    <input type="email" name="userEmail" id="" class="form-control" placeholder="Insira seu email" required>
                    <div class="text-center mt-4">
                        <input type="submit" value="Enviar" name="submit" class="btn btn-success w-50">
                    </div>
                </form>                
            </div>
        </div>
    </div>
</body>
</html>