<?php

session_start();

require("config.php");
require("conexao.php");
require("config-exibicao.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "index.php", "Necessario fazer login para excluir exibicoes");

if ($logado == 1) {
    $id = $_GET["id"];
    $idUsuario = $_SESSION["id"];

    $exibicao = buscarExibicao($id, $conn);

    if ($exibicao != "" && $exibicao["id_usuario"] == $idUsuario) {
        $resultado = deletarExibicao($id, $conn);

        if ($resultado) {
            header("Location: listar-exibicao.php?tipo=1&mensagem=Exibicao excluida com sucesso");
        } else {
            header("Location: listar-exibicao.php?tipo=0&mensagem=Erro durante a exclusao da exibicao");
        }
    } else {
        header("Location: listar-exibicao.php?tipo=0&mensagem=Exibicao nao encontrada ou acesso negado");
    }
}

mysqli_close($conn);

?>

