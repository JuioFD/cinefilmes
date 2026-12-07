<?php

session_start();

require("config.php");
require("conexao.php");
require("config-usuario.php");

$logado = @$_SESSION["logado"];

echo criarTopo($logado, "Início - CineDiário");
verificaMensagem();
echo criaPaginaInicial($conn);
echo criarRodape();

mysqli_close($conn);

?>
