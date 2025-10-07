<div id="topo" class="container-fluid no-padding-left-right">
    <img id="background" src="imagens/aiqsede-background.png" alt="">
    <div id="filtro"></div>
    <img id="logo" src="imagens/aiqsede-logo.png" alt="">
    <a data-toggle="modal" data-target="#modalLoginCadastro">ENTRAR // CADASTRAR</a>
</div>

<div class="modal fade padding-mobile" id="modalLoginCadastro" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <ul class="nav nav-tabs">
                <li class="active col-xs-6 no-padding-left-right"><a data-toggle="tab" href="#entrar">ENTRAR</a></li>
                <li class="col-xs-6 no-padding-left-right"><a data-toggle="tab" href="#cadastrar">CADASTRAR</a></li>
            </ul>
            <div class="tab-content">
                <div id="entrar" class="tab-pane fade in active">
                    <form action="paginas/crud/login.php" method="post">
                        <div id="col-email-login" class="col-xs-12 no-padding-left-right">
                            <img src="imagens/email.png" alt="">
                            <input type="email" name="login" id="email-login" placeholder="email" required>
                        </div>
                        <div id="col-senha-login" class="col-xs-12 no-padding-left-right">
                            <img src="imagens/senha.png" alt="">
                            <input type="password" name="senha" id="password-login" placeholder="senha" required>
                        </div>
                        <div id="col-entrar" class="col-xs-12 no-padding-left-right">
                            <button name="entrar" type="submit">PRONTO!</button>
                        </div>
                    </form>
                </div>
                <div id="cadastrar" class="tab-pane fade">
                    <form action="paginas/crud/cadastro.php" method="post">
                        <div id="col-nome" class="col-xs-12 no-padding-left-right">
                            <img src="imagens/nome.png" alt="">
                            <input type="text" name="nome" id="nome" placeholder="nome" required>
                        </div>
                        <div id="col-email" class="col-xs-12 no-padding-left-right">
                            <img src="imagens/email.png" alt="">
                            <input type="email" name="login" id="email" placeholder="email" required>
                        </div>
                        <div id="col-telefone" class="col-xs-12 no-padding-left-right">
                            <img src="imagens/telefone.png" alt="">
                            <input type="tel" name="telefone" id="telefone" placeholder="telefone" required>
                        </div>
                        <div id="col-aniversario" class="col-xs-12 no-padding-left-right">
                            <img src="imagens/aniversario.png" alt="">
                            <input type="date" name="aniversario" id="aniversario" placeholder="aniversário" required>
                        </div>
                        <div id="col-senha" class="col-xs-12 no-padding-left-right">
                            <img src="imagens/senha.png" alt="">
                            <input type="password" name="senha" id="password" placeholder="senha" required>
                        </div>
                        <div id="col-cadastrar" class="col-xs-12 no-padding-left-right">
                            <button name="cadastro" type="submit">PRONTO!</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
