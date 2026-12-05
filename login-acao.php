<?php

session_start();

require("conexao.php");
require("config-usuario.php");

$email = $_POST["usuario"];
$senha = $_POST["senha"];
$senha_cript = md5($senha);

$usuario = buscarLogin($email, $senha_cript, $conn);

if ($usuario != "") {
    $_SESSION["logado"] = 1;
    $_SESSION["nome"] = $usuario["email"];
    $_SESSION["id"] = $usuario["id"];

    header("Location: logado.php?tipo=1&mensagem=Login realizado com sucesso");
} else {
    $_SESSION["logado"] = 0;

    header("Location: login.php?tipo=0&mensagem=Usuario ou senha incorretos");
}

mysqli_close($conn);

?>
