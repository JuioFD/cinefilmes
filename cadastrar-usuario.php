<?php

session_start();

require("config.php");

echo criarTopo(0, "Cadastro - CineDiário");
verificaMensagem();
echo criaFormularioCadastroUsuario();
echo criarRodape();

?>
