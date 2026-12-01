<?php

function criaFormularioCadastroFilme() {
    return '<main>
        <form class="login" action="inserir-filme.php" method="POST">
            <h2>Cadastrar Filme</h2>

            <div class="campo">
                <label for="titulo">Título</label>
                <input
                    class="input-login"
                    type="text"
                    name="titulo"
                    id="titulo"
                    required>
            </div>

            <div class="campo">
                <label for="ano">Ano de Lançamento</label>
                <input
                    class="input-login"
                    type="number"
                    name="ano"
                    id="ano"
                    min="1888"
                    required>
            </div>

            <div class="campo">
                <label for="genero">Gênero</label>
                <input
                    class="input-login"
                    type="text"
                    name="genero"
                    id="genero"
                    required>
            </div>

            <div class="campo">
                <label for="sinopse">Sinopse</label>
                <textarea
                    class="input-login"
                    name="sinopse"
                    id="sinopse"
                    rows="4"
                    required></textarea>
            </div>

            <div class="botoes">
                <button type="submit" class="btn ativo">Cadastrar</button>
                <button type="reset" class="btn">Limpar</button>
                <a class="btn" href="listar.filme.php">Voltar</a>
            </div>
        </form>
    </main>';
}

function inserirFilme($titulo, $ano, $genero, $sinopse, $conn) {
    $sql = "INSERT INTO filmes (titulo, ano, genero, sinopse) VALUES ('$titulo', '$ano', '$genero', '$sinopse')";

    $resultado = mysqli_query($conn, $sql);

    return $resultado;
}

function listarFilmes($conn) {
    $sql = "SELECT * FROM filmes";

    $resultado = mysqli_query($conn, $sql);
    $html = "";

    if (mysqli_num_rows($resultado) > 0) {
        $html = '
        <main>
            <div class="titulo-secao">
                <h2>Filmes Cadastrados</h2>
                <a class="btn ativo" href="cadastrar-filme.php">Cadastrar Filme</a>
            </div>

            <div class="tabela-container">
                <table class="tabela-filmes">
                    <tr>
                        <th>Título</th>
                        <th>Ano</th>
                        <th>Gênero</th>
                        <th>Ações</th>
                    </tr>';

        while ($dados = mysqli_fetch_assoc($resultado)) {
            $html .= '
                    <tr>
                        <td>'.$dados["titulo"].'</td>
                        <td>'.$dados["ano"].'</td>
                        <td>'.$dados["genero"].'</td>
                        <td class="acoes">
                            <a href="buscar.filme.php?id='.$dados["id"].'">Editar</a>
                            <a href="excluir-filme.php?id='.$dados["id"].'">Excluir</a>
                        </td>
                    </tr>';
        }

        $html .= '
                </table>
            </div>
        </main>';
    } else {
        $html = '<main>
            <div class="titulo-secao">
                <h2>Filmes Cadastrados</h2>
                <a class="btn ativo" href="cadastrar-filme.php">Cadastrar Filme</a>
            </div>
            <p>Nenhum filme cadastrado!</p>
        </main>';
    }

    return $html;
}

function buscarFilme($id, $conn) {
    $dados = "";

    $sql = "SELECT * FROM filmes WHERE id = $id";
    $resultado = mysqli_query($conn, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $dados = mysqli_fetch_assoc($resultado);
    }

    return $dados;
}

function criaFormularioEditarFilme($id, $titulo, $ano, $genero, $sinopse) {
    return '<main>
        <form class="login" action="editar-filme.php?id='.$id.'" method="POST">
            <h2>Editar Filme</h2>

            <div class="campo">
                <label for="titulo">Título</label>
                <input
                    class="input-login"
                    type="text"
                    name="titulo"
                    id="titulo"
                    value="'.$titulo.'"
                    required>
            </div>

            <div class="campo">
                <label for="ano">Ano de Lançamento</label>
                <input
                    class="input-login"
                    type="number"
                    name="ano"
                    id="ano"
                    value="'.$ano.'"
                    min="1888"
                    required>
            </div>

            <div class="campo">
                <label for="genero">Gênero</label>
                <input
                    class="input-login"
                    type="text"
                    name="genero"
                    id="genero"
                    value="'.$genero.'"
                    required>
            </div>

            <div class="campo">
                <label for="sinopse">Sinopse</label>
                <textarea
                    class="input-login"
                    name="sinopse"
                    id="sinopse"
                    rows="4"
                    required>'.$sinopse.'</textarea>
            </div>

            <div class="botoes">
                <button type="submit" class="btn ativo">Salvar</button>
                <a class="btn" href="listar.filme.php">Cancelar</a>
            </div>
        </form>
    </main>';
}

function atualizarFilme($id, $titulo, $ano, $genero, $sinopse, $conn) {
    $sql = "UPDATE filmes SET titulo = '$titulo', ano = '$ano', genero = '$genero', sinopse = '$sinopse' WHERE id = $id";

    $resultado = mysqli_query($conn, $sql);
    return $resultado;
}

function deletarFilme($id, $conn) {
    $sql = "DELETE FROM filmes WHERE id = $id";

    $resultado = mysqli_query($conn, $sql);
    return $resultado;
}

?>

