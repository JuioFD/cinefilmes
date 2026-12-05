<?php

session_start();

require("config.php");
require("conexao.php");
require("config-filme.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "index.php", "Necessario fazer login para listar filmes");

if ($logado == 1) {
    echo criarTopo($logado);
    verificaMensagem();
    echo listarFilmes($conn);
    echo criarRodape();
}

mysqli_close($conn);

?>

