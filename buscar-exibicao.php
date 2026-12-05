<?php

session_start();

require("config.php");
require("conexao.php");
require("config-exibicao.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "index.php", "Necessario fazer login para editar exibicoes");

if ($logado == 1) {
    $id = $_GET["id"];

    $exibicao = buscarExibicao($id, $conn);

    if ($exibicao != "") {
        echo criarTopo($logado);

        echo criaFormularioEditarExibicao(
            $exibicao["id"],
            $exibicao["id_filme"],
            $exibicao["data"],
            $exibicao["nota"],
            $exibicao["comentario"],
            $conn
        );

        echo criarRodape();
    } else {
        header("Location: listar-exibicao.php?tipo=0&mensagem=Exibicao nao encontrada");
    }
}

mysqli_close($conn);

?>

