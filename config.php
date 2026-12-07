<?php

function criarTopo($logado = 0, $titulo = "CineDiário")
{
    return '<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>'.$titulo.'</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <header>
        <h1>CineDiário</h1>
        '.criaMenu($logado).'
    </header>';
}

function criaMenu($logado = 0)
{
    $html = "";

    if ($logado == 1) {
        $html = '<nav>
            '.criarLinkMenu("logado.php", "Início").'
            '.criarLinkMenu("listar-filme.php", "Filmes").'
            '.criarLinkMenu("reviews.php", "Avaliações").'
            '.criarLinkMenu("cadastrar-filme.php", "Cadastrar Filme").'
            '.criarLinkMenu("listar-exibicao.php", "Meu Diário").'
            '.criarLinkMenu("cadastrar-exibicao.php", "Registrar Exibição").'
            '.criarLinkMenu("sair.php", "Sair").'
        </nav>';
    } else {
        $html = '<nav>
            '.criarLinkMenu("index.php", "Início").'
            <a class="btn" href="index.php#filmes">Filmes</a>
            '.criarLinkMenu("reviews.php", "Avaliações").'
            '.criarLinkMenu("login.php", "Entrar").'
            '.criarLinkMenu("cadastrar-usuario.php", "Criar conta").'
        </nav>';
    }
    return $html;
}

function linkAtivo($link)
{
    $paginaAtual = basename($_SERVER["PHP_SELF"]);

    if ($link == $paginaAtual) {
        return "ativo";
    } else {
        return "";
    }
}

function criarLinkMenu($pagina, $nome)
{
    return '<a class="btn '.linkAtivo($pagina).'" href="'.$pagina.'">'.$nome.'</a>';
}

function criarRodape()
{
    return '<footer>
        <p>CineDiário - Trabalho de Back-End I</p>
    </footer>

</body>
</html>';
}

function criaPaginaInicial($conn)
{
    $html = '<main>
        <section class="apresentacao">
            <h2>Seus filmes em um só lugar.</h2>
            <p>Organize os filmes que assistiu, dê notas e registre suas avaliações.</p>
            <a class="btn ativo" href="login.php">Entrar</a>
        </section>

        <section id="filmes">
            <h2>Filmes em Destaque</h2>

            <div class="lista-filmes">
                <article class="filme">
                    <img src="img/interestelar.png" alt="Interestelar">
                    <h3>Interestelar</h3>
                    <p>2014</p>
                </article>

                <article class="filme">
                    <img src="img/truman.png" alt="O Show de Truman">
                    <h3>O Show de Truman</h3>
                    <p>1998</p>
                </article>

                <article class="filme">
                    <img src="img/clube-da-luta.png" alt="Clube da Luta">
                    <h3>Clube da Luta</h3>
                    <p>1999</p>
                </article>
            </div>
        </section>';

    $html .= criarAvaliacoesRecentes($conn);

    $html .= '</main>';
    return $html;
}

function criarAvaliacoesRecentes($conn)
{
    $sql = "SELECT * FROM registros_exibicao ORDER BY id DESC LIMIT 3";
    $resultado = mysqli_query($conn, $sql);

    $html = '<section class="ultimas-avaliacoes">
        <h2>Avaliações Recentes</h2>';

    if (mysqli_num_rows($resultado) > 0) {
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

            $html .= '<article class="resumo-review">
                <h3>'.$filme["titulo"].' ('.$filme["ano"].')</h3>

                <strong class="estrelas">'.$dados["nota"].'/5</strong>

                <p>Por: '.$autor.'</p>
                <p>'.$dados["comentario"].'</p>
            </article>';
        }
    } else {
        $html .= '<p>Nenhuma avaliação cadastrada!</p>';
    }

    $html .= '<p>
        <a class="btn" href="reviews.php">Ver todas as avaliações</a>
    </p>
    </section>';
    return $html;
}

function criaLogin()
{
    return '<main>
       <form class="login" action="login-acao.php" method="POST">
            <h2>Login</h2>

            <div class="campo">
                <label for="usuario">Usuário ou E-mail</label>
                <input
                    class="input-login"
                    type="text"
                    name="usuario"
                    id="usuario"
                    required>
            </div>

            <div class="campo">
                <label for="senha">Senha</label>
                <input
                    class="input-login"
                    type="password"
                    name="senha"
                    id="senha"
                    required>
            </div>

            <div class="botoes">
                <button type="submit" class="btn ativo">Entrar</button>
                <button type="reset" class="btn">Limpar</button>
                <a class="btn" href="cadastrar-usuario.php">Criar conta</a>
            </div>
       </form>
    </main>';
}

function criaPaginaLogado()
{
    return '<main>
        <h2>Meu Diário</h2>
        <p>Gerencie seus filmes e registros de exibição.</p>

        <div class="painel-opcoes">
            <section class="grupo-opcoes">
                <h3>Filmes</h3>
                <p>Consulte e cadastre filmes no catálogo.</p>
                <a href="listar-filme.php">Ver Filmes</a>
                <a href="cadastrar-filme.php">Cadastrar Filme</a>
            </section>

            <section class="grupo-opcoes">
                <h3>Registros de Exibição</h3>
                <p>Veja suas avaliações e filmes assistidos.</p>
                <a href="listar-exibicao.php">Ver Diário</a>
                <a href="cadastrar-exibicao.php">Registrar Exibição</a>
            </section>
        </div>
    </main>';
}

function verificaMensagem()
{
    $tipo = "";
    $mensagem = "";

    if (isset($_GET["mensagem"])) {
        $mensagem = $_GET["mensagem"];
    }

    if (isset($_GET["tipo"])) {
        $tipo = $_GET["tipo"];
    }

    if ($mensagem != "") {
        echo criaMensagem($tipo, $mensagem);
    }
}

function criaMensagem($tipo, $mensagem)
{
    $tipomsg = "";

    if ($tipo == 0) {
        $tipomsg = "mensagem-erro";
    } else {
        $tipomsg = "mensagem-sucesso";
    }
    return '<div class="'.$tipomsg.'">'.$mensagem.'</div>';
}

function paginaRestrita($logado, $pagina = "index.php", $mensagem = "Necessario fazer login para acessar esta pagina")
{
    if ($logado != 1) {
        header("Location: $pagina?tipo=0&mensagem=$mensagem");
    }
}

function criaFormularioCadastroUsuario()
{
    return '<main>
        <form class="login" action="inserir-usuario.php" method="POST">
            <h2>Cadastrar Usuário</h2>

            <div class="campo">
                <label for="nome_usuario">Nome de Usuário</label>
                <input
                    class="input-login"
                    type="text"
                    name="nome_usuario"
                    id="nome_usuario"
                    required>
            </div>

            <div class="campo">
                <label for="email">E-mail</label>
                <input
                    class="input-login"
                    type="email"
                    name="email"
                    id="email"
                    required>
            </div>

            <div class="campo">
                <label for="senha">Senha</label>
                <input
                    class="input-login"
                    type="password"
                    name="senha"
                    id="senha"
                    required>
            </div>

            <div class="botoes">
                <button type="submit" class="btn ativo">Cadastrar</button>
                <button type="reset" class="btn">Limpar</button>
                <a class="btn" href="login.php">Voltar</a>
            </div>
        </form>
    </main>';
}

?>

