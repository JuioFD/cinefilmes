<?php

require("conexao.php");
require("config-exibicao.php");

$id = $_GET["id"];
$idFilme = $_POST["id_filme"];
$data = $_POST["data"];
$nota = $_POST["nota"];
$comentario = $_POST["comentario"];

$exibicao = buscarExibicao($id, $conn);

if ($exibicao != "") {
    $resultado = atualizarExibicao($id, $idFilme, $data, $nota, $comentario, $conn);

    if ($resultado) {
        header("Location: listar-exibicao.php?tipo=1&mensagem=Exibicao atualizada com sucesso");
    } else {
        header("Location: listar-exibicao.php?tipo=0&mensagem=Erro durante a edicao da exibicao");
    }
} else {
    header("Location: listar-exibicao.php?tipo=0&mensagem=Exibicao nao encontrada");
}

mysqli_close($conn);

?>
