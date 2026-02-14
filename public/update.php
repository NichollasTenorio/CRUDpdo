<?php
session_start();
use App\Models\User;
require_once "../common.php";

$id = $_GET['id'];
$query = "SELECT * FROM users WHERE ID_user = $id";

$sql = $pdo->prepare($query);
$sql->execute();

$user = $sql->fetchObject(User::class);
?>
<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <h1 class="text-center mt-4">Update / Alterar</h1>
            <div class="col-4 shadow p-3 mb-5 bg-body-tertiary rounded mt-4">
                <form action="../actions/update.php" method="post">
                    <label for="">Nome de Usuário</label>
                    <br>
                    <input type="text" name="userName" id="" class="form-control" placeholder="Insira seu nome" value="<?php echo $user->getUserName(); ?>">
                    <br><br>
                    <label for="">Telefone de Usuário</label>
                    <br>
                    <input type="number" name="userPhone" id="" class="form-control" placeholder="Insira seu Telefone" value="<?php echo $user->getUserPhone() ?>">
                    <br><br>
                    <label for="">Email de Usuário</label>
                    <br>
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <input type="email" name="userEmail" id="" class="form-control" placeholder="Insira seu email" value="<?php echo $user->getUserEmail()?>">
                    <div class="text-center mt-4">
                    <?php
                        // if(isset($_SESSION['alert'])){
                        //     if($_SESSION['alert']['type'] == 'success'){
                        //         echo '
                        //         <script>
                        //             alert("Sucesso ao Alterar usuário!");
                        //             window.location.href="read.php"
                        //         </script>';
                        //     }else{
                        //         echo '
                        //         <script>
                        //             alert("Erro ao Alterar usuário!");
                        //             window.location.href="read.php"
                        //         </script>';

                        //         unset($_SESSION['alert']);
                        //     }
                        // }
                    ?>
                        <input type="submit" value="Enviar" name="submit" class="btn btn-success w-50">
                    </div>
                </form>                
            </div>
        </div>
    </div>
</body>
</html>