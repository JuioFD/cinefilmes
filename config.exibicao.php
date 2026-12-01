<?php

function criaFormularioCadastroExibicao() {
    return '<main>
        <form class="login">
            <h2>Registrar Exibição</h2>

            <div class="campo">
                <label for="filme">Filme</label>
                <select
                    class="input-login"
                    name="id_filme"
                    id="filme"
                    required>
                    <option value="">Selecione um filme</option>
                    <option value="1">Interestelar</option>
                    <option value="2">O Show de Truman</option>
                    <option value="3">Clube da Luta</option>
                </select>
            </div>

            <div class="campo">
                <label for="data">Data da Exibição</label>
                <input
                    class="input-login"
                    type="date"
                    name="data"
                    id="data"
                    required>
            </div>

            <div class="campo">
                <label for="nota">Nota (0 a 5)</label>
                <input
                    class="input-login"
                    type="number"
                    name="nota"
                    id="nota"
                    min="0"
                    max="5"
                    step="1"
                    required>
            </div>

            <div class="campo">
                <label for="comentario">Comentário</label>
                <textarea
                    class="input-login"
                    name="comentario"
                    id="comentario"
                    rows="5"></textarea>
            </div>

            <div class="botoes">
                <button type="button" class="btn ativo">Registrar</button>
                <button type="reset" class="btn">Limpar</button>
                <a class="btn" href="listar-exibicao.php">Voltar</a>
            </div>
        </form>
    </main>';
}

function listarExibicoes() {
    return '<main>
        <div class="titulo-secao">
            <div>
                <span class="subtitulo">MEU HISTÓRICO</span>
                <h2>Diário de Filmes</h2>
            </div>

            <a class="btn ativo" href="cadastrar-exibicao.php">Nova Exibição</a>
        </div>

        <div class="lista-registros">
            <article class="registro">
                <img src="img/interestelar.png" alt="Interestelar">

                <div class="registro-conteudo">
                    <h3>Interestelar <span>2014</span></h3>

                    <div class="registro-dados">
                        <span class="estrelas">★★★★★</span>
                        <span>Assistido em 12/11/2026</span>
                    </div>

                    <p>Um daqueles filmes que dá vontade de rever só pela trilha sonora.</p>

                    <div class="registro-acoes">
                        <a href="editar-exibicao.php">Editar</a>
                        <a href="excluir-exibicao.php">Excluir</a>
                    </div>
                </div>
            </article>

            <article class="registro">
                <img src="img/truman.png" alt="O Show de Truman">

                <div class="registro-conteudo">
                    <h3>O Show de Truman <span>1998</span></h3>

                    <div class="registro-dados">
                        <span class="estrelas">★★★★☆</span>
                        <span>Assistido em 15/10/2026</span>
                    </div>

                    <p>O tipo de filme que faz você pensar sobre a história mesmo depois de terminar.</p>

                    <div class="registro-acoes">
                        <a href="editar-exibicao.php">Editar</a>
                        <a href="excluir-exibicao.php">Excluir</a>
                    </div>
                </div>
            </article>

            <article class="registro">
                <img src="img/clube-da-luta.png" alt="Clube da Luta">

                <div class="registro-conteudo">
                    <h3>Clube da Luta <span>1999</span></h3>

                    <div class="registro-dados">
                        <span class="estrelas">★★★★★</span>
                        <span>Assistido em 20/09/2026</span>
                    </div>

                    <p>Definitivamente um filme que vale uma segunda assistida.</p>

                    <div class="registro-acoes">
                        <a href="editar-exibicao.php">Editar</a>
                        <a href="excluir-exibicao.php">Excluir</a>
                    </div>
                </div>
            </article>
        </div>
    </main>';
}

function criaFormularioEditarExibicao() {
    return '<main>
        <form class="login">
            <h2>Editar Exibição</h2>

            <div class="campo">
                <label for="filme">Filme</label>
                <select
                    class="input-login"
                    name="id_filme"
                    id="filme"
                    required>
                    <option value="1" selected>Interestelar</option>
                    <option value="2">O Show de Truman</option>
                    <option value="3">Clube da Luta</option>
                </select>
            </div>

            <div class="campo">
                <label for="data">Data da Exibição</label>
                <input
                    class="input-login"
                    type="date"
                    name="data"
                    id="data"
                    value="2026-11-12"
                    required>
            </div>

            <div class="campo">
                <label for="nota">Nota (0 a 5)</label>
                <input
                    class="input-login"
                    type="number"
                    name="nota"
                    id="nota"
                    min="0"
                    max="5"
                    value="5"
                    required>
            </div>

            <div class="campo">
                <label for="comentario">Comentário</label>
                <textarea
                    class="input-login"
                    name="comentario"
                    id="comentario"
                    rows="5">Um daqueles filmes que dá vontade de rever só pela trilha sonora.</textarea>
            </div>

            <div class="botoes">
                <button type="button" class="btn ativo">Salvar</button>
                <a class="btn" href="listar-exibicao.php">Cancelar</a>
            </div>
        </form>
    </main>';
}

function criaExclusaoExibicao() {
    return '<main>
        <h2>Excluir Registro</h2>
        <p>Deseja realmente excluir este registro de exibição?</p>
        <p><strong>Interestelar - 12/11/2026</strong></p>

        <div class="botoes">
            <button type="button" class="btn ativo">Confirmar Exclusão</button>
            <a class="btn" href="listar-exibicao.php">Cancelar</a>
        </div>
    </main>';
}

?>
