<?php

require("config.php");
require("conexao.php");
require("config-filme.php");

echo criarTopo();
verificaMensagem();
echo listarFilmes($conn);
echo criarRodape();

mysqli_close($conn);

?>

