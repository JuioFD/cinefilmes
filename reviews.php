<?php

session_start();

require("config.php");
require("conexao.php");
require("config-usuario.php");
require("config-exibicao.php");

$logado = @$_SESSION["logado"];

echo criarTopo($logado, "Avaliações - CineDiário");
echo listarReviewsPublicas($conn);
echo criarRodape();

mysqli_close($conn);

?>
