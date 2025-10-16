<?php
session_start();
include_once('conexao.php');

if (!isset($_SESSION['usuario_id'])) {
    die("Você precisa estar logado.");
}

$user_id = $_SESSION['usuario_id'];

if (!isset($_GET['id'])) {
    die("ID da tarefa não especificado.");
}

$tarefa_id = $_GET['id'];


$query = mysqli_query($conexao, "DELETE FROM tarefas WHERE id=$tarefa_id AND user_id=$user_id") or die(mysqli_error($conexao));


header("Location: tarefa.php");
exit;
?>
