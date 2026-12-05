<?php

session_start();

require("config.php");
require("conexao.php");
require("config-filme.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "index.php", "Necessario fazer login para editar filmes");

if ($logado == 1) {
    $id = $_GET["id"];
    $titulo = $_POST["titulo"];
    $ano = $_POST["ano"];
    $genero = $_POST["genero"];
    $sinopse = $_POST["sinopse"];

    $filme = buscarFilme($id, $conn);

    if ($filme != "") {
        $resultado = atualizarFilme($id, $titulo, $ano, $genero, $sinopse, $conn);

        if ($resultado) {
            header("Location: listar-filme.php?tipo=1&mensagem=Filme atualizado com sucesso");
        } else {
            header("Location: listar-filme.php?tipo=0&mensagem=Erro durante a edicao do filme");
        }
    } else {
        header("Location: listar-filme.php?tipo=0&mensagem=Filme nao encontrado");
    }
}

mysqli_close($conn);

?>


