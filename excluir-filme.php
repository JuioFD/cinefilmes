<?php

session_start();

require("config.php");
require("conexao.php");
require("config-filme.php");

$logado = @$_SESSION["logado"];

paginaRestrita($logado, "index.php", "Necessario fazer login para excluir filmes");

if ($logado == 1) {
    $id = $_GET["id"];

    $filme = buscarFilme($id, $conn);

    if ($filme != "") {
        $sql = "SELECT * FROM registros_exibicao WHERE id_filme = $id";
        $resultado = mysqli_query($conn, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            header("Location: listar-filme.php?tipo=0&mensagem=Nao e possivel excluir um filme que possui avaliacoes");
        } else {
            $resultado = deletarFilme($id, $conn);

            if ($resultado) {
                header("Location: listar-filme.php?tipo=1&mensagem=Filme excluido com sucesso");
            } else {
                header("Location: listar-filme.php?tipo=0&mensagem=Erro durante a exclusao do filme");
            }
        }
    } else {
        header("Location: listar-filme.php?tipo=0&mensagem=Filme nao encontrado");
    }
}

mysqli_close($conn);

?>
