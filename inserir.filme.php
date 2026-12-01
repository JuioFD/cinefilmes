<?php

require("conexao.php");
require("config.filme.php");

$titulo = $_POST["titulo"];
$ano = $_POST["ano"];
$genero = $_POST["genero"];
$sinopse = $_POST["sinopse"];

$resultado = inserirFilme($titulo, $ano, $genero, $sinopse, $conn);

if ($resultado) {
    header("Location: listar.filme.php?tipo=1&mensagem=Filme cadastrado com sucesso");
} else {
    header("Location: cadastrar-filme.php?tipo=0&mensagem=Erro no cadastro do filme");
}

mysqli_close($conn);

?>
