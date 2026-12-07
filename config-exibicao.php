<?php

function criaFormularioCadastroExibicao($conn)
{
    $sql = "SELECT * FROM filmes";
    $resultado = mysqli_query($conn, $sql);
    $opcoes = '<option value="">Selecione um filme</option>';

    while ($dados = mysqli_fetch_assoc($resultado)) {
        $opcoes .= '<option value="'.$dados["id"].'">'.$dados["titulo"].'</option>';
    }

    return '<main>
        <form class="login" action="inserir-exibicao.php" method="POST">
            <h2>Registrar Exibição</h2>

            <div class="campo">
                <label for="filme">Filme</label>
                <select class="input-login" name="id_filme" id="filme" required>
                    '.$opcoes.'
                </select>
            </div>

            <div class="campo">
                <label for="data">Data da Exibição</label>
                <input class="input-login" type="date" name="data" id="data" required>
            </div>

            <div class="campo">
                <label for="nota">Nota (0 a 5)</label>
                <input class="input-login" type="number" name="nota" id="nota" min="0" max="5" step="1" required>
            </div>

            <div class="campo">
                <label for="comentario">Comentário</label>
                <textarea class="input-login" name="comentario" id="comentario" rows="5"></textarea>
            </div>

            <div class="botoes">
                <button type="submit" class="btn ativo">Registrar</button>
                <button type="reset" class="btn">Limpar</button>
                <a class="btn" href="listar-exibicao.php">Voltar</a>
            </div>
        </form>
    </main>';
}

function inserirExibicao($idFilme, $data, $nota, $comentario, $idUsuario, $conn)
{
    $sql = "INSERT INTO registros_exibicao (id_filme, data, nota, comentario, id_usuario) VALUES ('$idFilme', '$data', '$nota', '$comentario', '$idUsuario')";

    $resultado = mysqli_query($conn, $sql);
    return $resultado;
}

function listarExibicoes($idUsuario, $conn)
{
    $sql = "SELECT * FROM registros_exibicao WHERE id_usuario = '$idUsuario' ORDER BY id DESC";

    $resultado = mysqli_query($conn, $sql);

    $html = '<main>
        <div class="titulo-secao">
            <div>
                <p class="subtitulo">MEU HISTÓRICO</p>
                <h2>Diário de Filmes</h2>
            </div>
            <a class="btn ativo" href="cadastrar-exibicao.php">Nova Exibição</a>
        </div>';

    if (mysqli_num_rows($resultado) > 0) {
        $html .= '<div class="lista-registros">';

        while ($dados = mysqli_fetch_assoc($resultado)) {
            $idFilme = $dados["id_filme"];

            $sqlFilme = "SELECT * FROM filmes WHERE id = $idFilme";
            $resultadoFilme = mysqli_query($conn, $sqlFilme);
            $filme = mysqli_fetch_assoc($resultadoFilme);

            $data = date("d/m/Y", strtotime($dados["data"]));

            $html .= '<article class="registro">
                <div class="registro-conteudo">
                    <h3>'.$filme["titulo"].' ('.$filme["ano"].')</h3>

                    <div class="registro-dados">
                        <strong class="estrelas">'.$dados["nota"].'/5</strong>
                        <p>Assistido em '.$data.'</p>
                    </div>

                    <p>'.$dados["comentario"].'</p>

                    <div class="registro-acoes">
                        <a href="buscar-exibicao.php?id='.$dados["id"].'">Editar</a>
                        <a href="excluir-exibicao.php?id='.$dados["id"].'">Excluir</a>
                    </div>
                </div>
            </article>';
        }

        $html .= '</div>';
    } else {
        $html .= '<p>Nenhuma exibição registrada!</p>';
    }

    $html .= '</main>';
    return $html;
}

function listarReviewsPublicas($conn)
{
    $sql = "SELECT * FROM registros_exibicao ORDER BY id DESC";
    $resultado = mysqli_query($conn, $sql);

    $html = '<main>
        <div class="titulo-secao">
            <h2>Avaliações da Comunidade</h2>
        </div>';

    if (mysqli_num_rows($resultado) > 0) {
        $html .= '<div class="lista-registros">';

        while ($dados = mysqli_fetch_assoc($resultado)) {
            $idFilme = $dados["id_filme"];

            $sqlFilme = "SELECT * FROM filmes WHERE id = $idFilme";
            $resultadoFilme = mysqli_query($conn, $sqlFilme);
            $filme = mysqli_fetch_assoc($resultadoFilme);

            $autor = "Usuário não identificado";

            if ($dados["id_usuario"] != "") {
                $usuario = buscarUsuario($dados["id_usuario"], $conn);

                if ($usuario != "") {
                    $autor = $usuario["nome_usuario"];
                }
            }

            $data = date("d/m/Y", strtotime($dados["data"]));

            $html .= '<article class="registro">
                <div class="registro-conteudo">
                    <h3>'.$filme["titulo"].' ('.$filme["ano"].')</h3>

                    <div class="registro-dados">
                        <strong class="estrelas">'.$dados["nota"].'/5</strong>
                        <p>Assistido em '.$data.'</p>
                    </div>

                    <p>Por: '.$autor.'</p>
                    <p>'.$dados["comentario"].'</p>
                </div>
            </article>';
        }

        $html .= '</div>';
    } else {
        $html .= '<p>Nenhuma avaliação cadastrada!</p>';
    }

    $html .= '</main>';
    return $html;
}

function buscarExibicao($id, $conn)
{
    $dados = "";

    $sql = "SELECT * FROM registros_exibicao WHERE id = $id";
    $resultado = mysqli_query($conn, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $dados = mysqli_fetch_assoc($resultado);
    }
    return $dados;
}

function criaFormularioEditarExibicao($id, $idFilme, $data, $nota, $comentario, $conn)
{
    $sql = "SELECT * FROM filmes";
    $resultado = mysqli_query($conn, $sql);
    $opcoes = "";

    while ($dados = mysqli_fetch_assoc($resultado)) {
        $selecionado = "";

        if ($dados["id"] == $idFilme) {
            $selecionado = "selected";
        }

        $opcoes .= '<option value="'.$dados["id"].'" '.$selecionado.'>'.$dados["titulo"].'</option>';
    }

    return '<main>
        <form class="login" action="editar-exibicao.php?id='.$id.'" method="POST">
            <h2>Editar Exibição</h2>

            <div class="campo">
                <label for="filme">Filme</label>
                <select class="input-login" name="id_filme" id="filme" required>
                    '.$opcoes.'
                </select>
            </div>

            <div class="campo">
                <label for="data">Data da Exibição</label>
                <input class="input-login" type="date" name="data" id="data" value="'.$data.'" required>
            </div>

            <div class="campo">
                <label for="nota">Nota (0 a 5)</label>
                <input class="input-login" type="number" name="nota" id="nota" min="0" max="5" step="1" value="'.$nota.'" required>
            </div>

            <div class="campo">
                <label for="comentario">Comentário</label>
                <textarea class="input-login" name="comentario" id="comentario" rows="5">'.$comentario.'</textarea>
            </div>

            <div class="botoes">
                <button type="submit" class="btn ativo">Salvar</button>
                <a class="btn" href="listar-exibicao.php">Cancelar</a>
            </div>
        </form>
    </main>';
}

function atualizarExibicao($id, $idFilme, $data, $nota, $comentario, $conn)
{
    $sql = "UPDATE registros_exibicao SET id_filme = '$idFilme', data = '$data', nota = '$nota', comentario = '$comentario' WHERE id = $id";

    $resultado = mysqli_query($conn, $sql);
    return $resultado;
}

function deletarExibicao($id, $conn)
{
    $sql = "DELETE FROM registros_exibicao WHERE id = $id";

    $resultado = mysqli_query($conn, $sql);
    return $resultado;
}

?>

