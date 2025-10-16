<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Realizado</title>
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
            padding: 35px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 128, 0, 0.3); 
            text-align: center;
            transition: transform 0.3s;
        }
        .container:hover {
            transform: translateY(-5px); 
        }
        .button {
            display: inline-block;
            margin: 15px 10px 0 10px;
            padding: 12px 25px;
            background: linear-gradient(to right, #28a745, #2ecc71);
            color: white;
            text-decoration: none;
            font-weight: bold;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 128, 0, 0.2);
            transition: background 0.3s, transform 0.2s;
        }
        .button:hover {
            background: linear-gradient(to right, #1e7e34, #27ae60);
            transform: translateY(-2px);
        }
        p {
            color: #155724; 
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<?php
include_once('conexao.php');

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];

// Criptografa a senha antes de salvar
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

// Verifica se o e-mail já existe no banco
$check_email = mysqli_query($conexao, "SELECT * FROM usuarios WHERE email = '$email'");
if(mysqli_num_rows($check_email) > 0){
    echo "<div class='container'>";
    echo "<p>Este e-mail já está em uso. Tente outro!</p>";
    echo "<a href='index.html' class='button'>Voltar ao cadastro</a>";
    echo "</div>";
} else {

    $query = mysqli_query($conexao, "INSERT INTO usuarios (nome, email, senha_hash) 
                                     VALUES ('$nome', '$email', '$senha_hash')")
             or die(mysqli_error($conexao));

    echo "<div class='container'>";
    echo "<p>Usuário cadastrado com sucesso!</p>";
    echo "<a href='login.html' class='button'>Ir para o login</a>";
    echo "<a href='home.html' class='button'>Ir para página inicial</a>";
    echo "</div>";
}
?>
</body>
</html>
