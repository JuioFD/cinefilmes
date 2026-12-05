<?php

session_start();

require("config.php");
require("conexao.php");
require("config-exibicao.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "index.php", "Necessario fazer login para registrar exibicoes");

if ($logado == 1) {
    echo criarTopo($logado);
    verificaMensagem();
    echo criaFormularioCadastroExibicao($conn);
    echo criarRodape();
}

mysqli_close($conn);

?>
