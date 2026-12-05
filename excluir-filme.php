<?php

session_start();

require("config.php");
require("conexao.php");
require("config-filme.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "index.php", "Necessario fazer login para excluir filmes");

if ($logado == 1) {
    $id = $_GET["id"];

    $resultado = deletarFilme($id, $conn);

    if ($resultado) {
        header("Location: listar-filme.php?tipo=1&mensagem=Filme excluido com sucesso!");
    } else {
        echo "Erro durante a exclusao: " . mysqli_error($conn);
    }
}

mysqli_close($conn);

?>
