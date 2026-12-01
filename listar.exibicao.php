<?php

require("config.php");
require("config.exibicao.php");

echo criarTopo(1, "Registros de Exibição - CineDiário");
echo listarExibicoes();
echo criarRodape();

?>
