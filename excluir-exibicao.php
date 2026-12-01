<?php

require("config.php");
require("conexao.php");
require("config-exibicao.php");

$id = $_GET["id"];

$resultado = deletarExibicao($id, $conn);

if ($resultado) {
    header("Location: listar-exibicao.php?tipo=1&mensagem=Exibicao excluida com sucesso");
} else {
    echo "Erro durante a exclusao: " . mysqli_error($conn);
}

mysqli_close($conn);

?>
