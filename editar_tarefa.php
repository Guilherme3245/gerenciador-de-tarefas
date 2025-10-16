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

// Busca tarefa do usuário logado
$result = mysqli_query($conexao, "SELECT * FROM tarefas WHERE id = $tarefa_id AND user_id = $user_id");
if(mysqli_num_rows($result) == 0){
    die("Tarefa não encontrada ou você não tem permissão.");
}

$tarefa = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Editar Tarefa</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(to bottom, #d4edda, #a8e6a3);
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
    }
    .container {
        background: linear-gradient(to bottom, #ffffff, #d4f5d4);
        padding: 40px 30px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,128,0,0.3);
        width: 100%;
        max-width: 400px;
        display: flex;
        flex-direction: column;
    }
    label {
        margin-top: 10px;
        margin-bottom: 5px;
        font-weight: bold;
        color: #196f3d;
    }
    input[type="text"],
    input[type="date"],
    select {
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #28a745;
        outline: none;
        width: 100%;
        transition: box-shadow 0.3s, border 0.3s;
    }
    input[type="text"]:focus,
    input[type="date"]:focus,
    select:focus {
        box-shadow: 0 0 5px #28a745;
        border: 1px solid #1e7e34;
    }
    button {
        margin-top: 20px;
        padding: 12px;
        background: linear-gradient(to right, #28a745, #2ecc71);
        color: white;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background 0.3s, transform 0.2s;
        width: 100%;
    }
    button:hover {
        background: linear-gradient(to right, #1e7e34, #27ae60);
        transform: translateY(-2px);
    }
</style>
</head>
<body>
<div class="container">
<form action="atualizar_tarefa.php" method="POST">
<input type="hidden" name="id" value="<?php echo $tarefa['id']; ?>">

<label for="nome_tarefa">Tarefa:</label>
<input type="text" id="nome_tarefa" name="nome_tarefa" value="<?php echo htmlspecialchars($tarefa['titulo']); ?>" required>

<label for="assunto">Descrição:</label>
<input type="text" id="assunto" name="assunto" value="<?php echo htmlspecialchars($tarefa['descricao']); ?>" required>

<label for="status">Status:</label>
<select id="status" name="status" required>
<option value="pendente" <?php if($tarefa['status']=='pendente') echo 'selected'; ?>>Pendente</option>
<option value="em andamento" <?php if($tarefa['status']=='em andamento') echo 'selected'; ?>>Em andamento</option>
<option value="concluida" <?php if($tarefa['status']=='concluida') echo 'selected'; ?>>Concluída</option>
</select>

<label for="prazo">Prazo:</label>
<input type="date" id="prazo" name="prazo" value="<?php echo $tarefa['prazo']; ?>" required>

<button type="submit">Atualizar</button>
</form>
</div>
</body>
</html>
