<?php

require("config.php");
require("conexao.php");
require("config-exibicao.php");

$id = $_GET["id"];

$exibicao = buscarExibicao($id, $conn);

if ($exibicao != "") {
    echo criarTopo();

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

mysqli_close($conn);

?>
