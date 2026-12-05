<?php

session_start();

require("config.php");
require("conexao.php");
require("config-exibicao.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "index.php", "Necessario fazer login para registrar exibicoes");

if ($logado == 1) {
    $idFilme = $_POST["id_filme"];
    $data = $_POST["data"];
    $nota = $_POST["nota"];
    $comentario = $_POST["comentario"];
    $idUsuario = $_SESSION["id"];
    $resultado = inserirExibicao($idFilme, $data, $nota, $comentario, $idUsuario, $conn);

    if ($resultado) {
        header("Location: listar-exibicao.php?tipo=1&mensagem=Exibicao cadastrada com sucesso");
    } else {
        header("Location: cadastrar-exibicao.php?tipo=0&mensagem=Erro no cadastro da exibicao");
    }
}

mysqli_close($conn);

?>

