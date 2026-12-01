<?php

require("config.php");
require("conexao.php");
require("config-filme.php");

$id = $_GET["id"];

$filme = buscarFilme($id, $conn);

if ($filme != "") {
    echo criarTopo();

    echo criaFormularioEditarFilme(
        $filme["id"],
        $filme["titulo"],
        $filme["ano"],
        $filme["genero"],
        $filme["sinopse"]
    );

    echo criarRodape();
} else {
    header("Location: listar-filme.php?tipo=0&mensagem=Filme nao encontrado");
}

mysqli_close($conn);

?>

