<?php

session_start();

require("config.php");
require("conexao.php");
require("config-filme.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "index.php", "Necessario fazer login para cadastrar filmes");

if ($logado == 1) {
    $titulo = $_POST["titulo"];
    $ano = $_POST["ano"];
    $genero = $_POST["genero"];
    $sinopse = $_POST["sinopse"];

    $resultado = inserirFilme($titulo, $ano, $genero, $sinopse, $conn);

    if ($resultado) {
        header("Location: listar-filme.php?tipo=1&mensagem=Filme cadastrado com sucesso");
    } else {
        header("Location: cadastrar-filme.php?tipo=0&mensagem=Erro no cadastro do filme");
    }
}

mysqli_close($conn);

?>
