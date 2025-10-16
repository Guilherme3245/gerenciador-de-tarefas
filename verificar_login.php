<?php
session_start();
include_once('conexao.php');

if(isset($_POST['email'], $_POST['senha'])) {
    $email = mysqli_real_escape_string($conexao, $_POST['email']);
    $senha = $_POST['senha'];

    // Busca o usuário pelo e-mail
    $result = mysqli_query($conexao, "SELECT * FROM usuarios WHERE email = '$email'");

    if (mysqli_num_rows($result) == 1) {
        $usuario = mysqli_fetch_assoc($result);

        // Verifica a senha
        if (password_verify($senha, $usuario['senha_hash'])) {
            // Cria sessão
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];

            header("Location: home.html");
            exit;
        } else {
            echo "❌ Senha incorreta!";
        }
    } else {
        echo "⚠️ Usuário não encontrado!";
    }
} else {
    echo "⚠️ Preencha todos os campos!";
}
?>
