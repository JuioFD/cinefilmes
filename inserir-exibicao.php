<?php

require("conexao.php");
require("config-exibicao.php");

$idFilme = $_POST["id_filme"];
$data = $_POST["data"];
$nota = $_POST["nota"];
$comentario = $_POST["comentario"];

$resultado = inserirExibicao($idFilme, $data, $nota, $comentario, $conn);

if ($resultado) {
    header("Location: listar-exibicao.php?tipo=1&mensagem=Exibicao cadastrada com sucesso");
} else {
    header("Location: cadastrar-exibicao.php?tipo=0&mensagem=Erro no cadastro da exibicao");
}

mysqli_close($conn);

?>
