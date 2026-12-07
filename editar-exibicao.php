<?php

session_start();

require("config.php");
require("conexao.php");
require("config-exibicao.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "index.php", "Necessario fazer login para editar exibicoes");

if ($logado == 1) {
    $id = $_GET["id"];
    $idFilme = $_POST["id_filme"];
    $data = $_POST["data"];
    $nota = $_POST["nota"];
    $comentario = $_POST["comentario"];
    $idUsuario = $_SESSION["id"];

    $exibicao = buscarExibicao($id, $conn);

    if ($exibicao != "" && $exibicao["id_usuario"] == $idUsuario) {
        $resultado = atualizarExibicao($id, $idFilme, $data, $nota, $comentario, $conn);

        if ($resultado) {
            header("Location: listar-exibicao.php?tipo=1&mensagem=Exibicao atualizada com sucesso");
        } else {
            header("Location: listar-exibicao.php?tipo=0&mensagem=Erro durante a edicao da exibicao");
        }
    } else {
        header("Location: listar-exibicao.php?tipo=0&mensagem=Exibicao nao encontrada ou acesso negado");
    }
}

mysqli_close($conn);

?>

