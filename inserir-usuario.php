<?php

require("conexao.php");
require("config-usuario.php");

$nomeUsuario = $_POST["nome_usuario"];
$email = $_POST["email"];
$senha = md5($_POST["senha"]);

$sql = "SELECT * FROM usuarios WHERE nome_usuario = '$nomeUsuario'";
$resultado = mysqli_query($conn, $sql);

if (mysqli_num_rows($resultado) > 0) {
    header("Location: cadastrar-usuario.php?tipo=0&mensagem=Nome de usuario ja cadastrado");
} else {
    $sql = "SELECT * FROM usuarios WHERE email = '$email'";
    $resultado = mysqli_query($conn, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        header("Location: cadastrar-usuario.php?tipo=0&mensagem=Email ja cadastrado");
    } else {
        $resultado = cadastrarUsuario($nomeUsuario, $email, $senha, $conn);

        if ($resultado) {
            header("Location: cadastrar-usuario.php?tipo=1&mensagem=Usuario cadastrado com sucesso");
        } else {
            header("Location: cadastrar-usuario.php?tipo=0&mensagem=Erro no cadastro do usuario");
        }
    }
}

mysqli_close($conn);

?>

