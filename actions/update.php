<?php
session_start();
require_once "../common.php";

use App\Models\User;

$id = $_POST['id'] ?? $_GET['id'] ?? null;
$id = filter_var($id, FILTER_SANITIZE_NUMBER_INT);

if (!$id) {
    header("Location: ../public/read.php");
    exit;
}

$query = "SELECT * FROM users WHERE ID_user = :id";
$sql = $pdo->prepare($query);
$sql->execute([':id' => $id]);
$user = $sql->fetchObject(User::class);

?>

<?php
try{
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])){
        $userName  = trim((string) $_POST['userName']);
        $userPhone = trim((string) $_POST['userPhone']);
        $userEmail = trim((string) $_POST['userEmail']);

        $query = "UPDATE users SET userName = :name, userPhone = :phone, userEmail = :email WHERE ID_user = :id";
        $sql = $pdo->prepare($query);
        $sql->execute([
            ':name'  => $userName,
            ':phone' => $userPhone,
            ':email' => $userEmail,
            ':id'    => $id
        ]);

        $_SESSION['alert'] = ['type' => 'success'];
        header("Location: ../public/read.php");
        exit;
    }
}catch(\Exception $e)
{
    $_SESSION['alert'] = ['type' => 'error'];
        header("Location: ../public/read.php");
        exit;
}
?>