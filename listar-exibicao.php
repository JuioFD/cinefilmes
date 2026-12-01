<?php

require("config.php");
require("conexao.php");
require("config-exibicao.php");

echo criarTopo();
verificaMensagem();
echo listarExibicoes($conn);
echo criarRodape();

mysqli_close($conn);

?>

