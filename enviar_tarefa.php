<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefa Cadastrada</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #d4edda, #a8e6a3);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: linear-gradient(to bottom, #ffffff, #d4f5d4);
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,128,0,0.3);
            text-align: center;
            width: 100%;
            max-width: 450px;
        }

        h1 {
            color: #155724;
            margin-bottom: 20px;
        }

        p {
            font-size: 18px;
            color: #1e4620;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            padding: 12px 25px;
            background: linear-gradient(to right, #28a745, #2ecc71);
            color: white;
            text-decoration: none;
            font-weight: bold;
            border-radius: 8px;
            transition: background 0.3s, transform 0.2s;
        }

        .btn:hover {
            background: linear-gradient(to right, #1e7e34, #27ae60);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <?php
    session_start();
    include_once('conexao.php');

    // Verifica se usuário está logado
    if (!isset($_SESSION['usuario_id'])) {
        die("Erro: você precisa estar logado para cadastrar tarefas.");
    }

    $user_id = $_SESSION['usuario_id']; // ✅ usar o mesmo nome da sessão do login

    $nome_tarefa = $_POST['nome_tarefa'];
    $assunto_tarefa = $_POST['assunto'];
    $status_tarefa = $_POST['status'];
    $prazo = $_POST['prazo']; 

    // Inserção no banco
    $query = mysqli_query($conexao, "INSERT INTO tarefas (user_id, titulo, descricao, status, prazo, created_at)
                                    VALUES ('$user_id', '$nome_tarefa', '$assunto_tarefa', '$status_tarefa', '$prazo', NOW())")
            or die(mysqli_error($conexao));

    echo "<div class='container'>";
    echo "<h1>✅ Sucesso!</h1>";
    echo "<p>Tarefa cadastrada com sucesso.</p>";
    echo "<a href='tarefa.php' class='btn'>Ver Minhas Tarefas</a> ";
    echo "<a href='novas_tarefa.html' class='btn'>Cadastrar Outra</a>";
    echo "</div>";
    ?>
</body>
</html>
