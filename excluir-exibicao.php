<?php

session_start();

require("config.php");
require("conexao.php");
require("config-exibicao.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "index.php", "Necessario fazer login para excluir exibicoes");

if ($logado == 1) {
    $id = $_GET["id"];

    $resultado = deletarExibicao($id, $conn);

    if ($resultado) {
        header("Location: listar-exibicao.php?tipo=1&mensagem=Exibicao excluida com sucesso");
    } else {
        echo "Erro durante a exclusao: " . mysqli_error($conn);
    }
}

mysqli_close($conn);

?>

