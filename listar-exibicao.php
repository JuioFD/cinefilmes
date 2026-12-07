<?php

session_start();

require("config.php");
require("conexao.php");
require("config-exibicao.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "index.php", "Necessario fazer login para listar exibicoes");

if ($logado == 1) {
    $idUsuario = $_SESSION["id"];

    echo criarTopo($logado);
    verificaMensagem();
    echo listarExibicoes($idUsuario, $conn);
    echo criarRodape();
}

mysqli_close($conn);

?>

