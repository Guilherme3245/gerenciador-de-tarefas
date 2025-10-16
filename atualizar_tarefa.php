<?php
session_start();
include_once('conexao.php');

if (!isset($_SESSION['usuario_id'])) {
    die("Você precisa estar logado.");
}

$user_id = $_SESSION['usuario_id'];

$id = $_POST['id'];
$nome_tarefa = $_POST['nome_tarefa'];
$assunto = $_POST['assunto'];
$status = $_POST['status'];
$prazo = $_POST['prazo'];

// Atualiza somente a tarefa do usuário logado
$query = mysqli_query($conexao, "UPDATE tarefas SET 
    titulo='$nome_tarefa',
    descricao='$assunto',
    status='$status',
    prazo='$prazo'
    WHERE id=$id AND user_id=$user_id") or die(mysqli_error($conexao));

header("Location: tarefa.php");
exit;
?>
