<?php

session_start();

require("config.php");
require("config-filme.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "index.php", "Necessario fazer login para cadastrar filmes");

if ($logado == 1) {
    echo criarTopo($logado);
    verificaMensagem();
    echo criaFormularioCadastroFilme();
    echo criarRodape();
}

?>

