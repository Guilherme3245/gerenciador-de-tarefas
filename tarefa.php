<?php
session_start();
include_once('conexao.php');

if (!isset($_SESSION['usuario_id'])) {
    die("Você precisa estar logado para ver suas tarefas.");
}

$user_id = $_SESSION['usuario_id'];

// Busca tarefas do usuário logado
$result = mysqli_query($conexao, "SELECT * FROM tarefas WHERE user_id = $user_id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Minhas Tarefas</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(to bottom, #d4edda, #a8e6a3);
    margin: 0;
    padding: 0;
}

nav {
    background: linear-gradient(to right, #28a745, #2ecc71);
    padding: 15px 30px;
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
}

nav a {
    color: white;
    text-decoration: none;
    margin: 5px 10px;
    font-weight: bold;
    padding: 8px 12px;
    border-radius: 6px;
    transition: background 0.3s;
}

nav a:hover {
    background: rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    color: #155724;
    margin-top: 20px;
}

table {
    width: 90%;
    margin: 20px auto;
    border-collapse: collapse;
    box-shadow: 0 4px 15px rgba(0,128,0,0.2);
    background: #ffffff;
    border-radius: 8px;
    overflow: hidden;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #28a745;
}

th {
    background-color: #28a745;
    color: white;
}

tr:hover {
    background-color: #d4f5d4;
}

a.button {
    padding: 6px 12px;
    background-color: #28a745;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    margin-right: 5px;
    font-weight: bold;
    transition: background 0.3s, transform 0.2s;
}

a.button:hover {
    background-color: #1e7e34;
    transform: translateY(-1px);
}

a.delete {
    background-color: #f44336;
}

a.delete:hover {
    background-color: #c0392b;
}

p {
    text-align: center;
    color: #155724;
    font-size: 16px;
    margin-top: 30px;
}
</style>
<script>
function confirmarExclusao(id) {
    if(confirm("Tem certeza que deseja apagar esta tarefa?")) {
        window.location.href = "apagar_tarefa.php?id=" + id;
    }
}
</script>
</head>
<body>
     <nav>
      <a href="home.html">Início</a>
      <a href="novas_tarefa.html">Novas tarefas</a>
      <a href="tarefa.php">Tarefas</a>
      <a href="index.html">Sair</a>
    </nav>
<h2>Minhas Tarefas</h2>

<?php if(mysqli_num_rows($result) > 0): ?>
<table>
<thead>
<tr>
<th>Título</th>
<th>Descrição</th>
<th>Status</th>
<th>Prazo</th>
<th>Criada em</th>
<th>Ações</th>
</tr>
</thead>
<tbody>
<?php while($tarefa = mysqli_fetch_assoc($result)): ?>
<tr>
<td><?php echo htmlspecialchars($tarefa['titulo']); ?></td>
<td><?php echo htmlspecialchars($tarefa['descricao']); ?></td>
<td><?php echo htmlspecialchars($tarefa['status']); ?></td>
<td><?php echo htmlspecialchars($tarefa['prazo']); ?></td>
<td><?php echo htmlspecialchars($tarefa['created_at']); ?></td>
<td>
  <a class="button" href="editar_tarefa.php?id=<?php echo $tarefa['id']; ?>">Editar</a>
  <a class="button delete" href="javascript:void(0);" onclick="confirmarExclusao(<?php echo $tarefa['id']; ?>)">Apagar</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
<?php else: ?>
<p>Você ainda não cadastrou nenhuma tarefa.</p>
<?php endif; ?>

<br>
</body>
</html>
