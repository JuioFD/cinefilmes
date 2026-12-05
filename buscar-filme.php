<?php

session_start();

require("config.php");
require("conexao.php");
require("config-filme.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "index.php", "Necessario fazer login para editar filmes");

if ($logado == 1) {
    $id = $_GET["id"];

    $filme = buscarFilme($id, $conn);

    if ($filme != "") {
        echo criarTopo($logado);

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
}

mysqli_close($conn);

?>

