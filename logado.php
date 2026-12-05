<?php

session_start();

require("config.php");

$logado = @$_SESSION["logado"];

paginaRestrita(
    $logado, "index.php", "Necessario fazer login para acessar esta pagina");

if ($logado == 1) {
    echo criarTopo($logado, "Área do Usuário - CineDiário");
    verificaMensagem();
    echo criaPaginaLogado();
    echo criarRodape();
}

?>

