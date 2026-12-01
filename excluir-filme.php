<?php

require("config.php");
require("conexao.php");
require("config-filme.php");

$id = $_GET["id"];

$resultado = deletarFilme($id, $conn);

if ($resultado) {
    header("Location: listar-filme.php?tipo=1&mensagem=Filme excluido com sucesso!");
} else {
    echo "Erro durante a exclusao: " . mysqli_error($conn);
}

mysqli_close($conn);

?>

