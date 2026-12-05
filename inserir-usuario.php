<?php

require("conexao.php");
require("config-usuario.php");

$nomeUsuario = $_POST["nome_usuario"];
$email = $_POST["email"];
$senha = md5($_POST["senha"]);

$resultado = cadastrarUsuario($nomeUsuario, $email, $senha, $conn);

if ($resultado) {
    header("Location: cadastrar-usuario.php?tipo=1&mensagem=Usuario cadastrado com sucesso");
} else {
    header("Location: cadastrar-usuario.php?tipo=0&mensagem=Erro no cadastro do usuario");
}

mysqli_close($conn);

?>
