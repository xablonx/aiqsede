<!DOCTYPE html>
<html>
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <meta http-equiv="Content-Language" content="PT-BR" />
    <meta name="author" content="Rennan Marcos Balan - Aiqsede" />
    <meta name="URL" content="http://www.aiqsede.com.br/" />
    <meta name="language" content="portuguese" />
    <meta name="revisit-after" content="2 days" />
    <meta name="document-state" content="Dynamic" />
    <meta name="document-distribution" content="Global" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css?family=Exo:400,500,700" rel="stylesheet"> 
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.2.0/css/all.css" integrity="sha384-hWVjflwFxL6sNzntih27bfxkr27PmbbK/iSvJ+a4+0owXq79v+lsFkW54bOGbiDQ" crossorigin="anonymous">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> 
  </head>
  <body>

<?php
    require_once("../conexao/conexao.php");
    session_start();
    $login_session = $_SESSION['login'];
    if(isset($login_session)) {
        $perfil = mysqli_fetch_assoc(mysqli_query($conexao, "SELECT * FROM usuario WHERE email = '$login_session'"));
        
?>

  <div id="dados-topo" class="container-fluid no-padding-left-right">
    <div class="col-xs-12 no-padding-left-right">
        <img id="logo-perfil" src="../imagens/aiqsede-logo-perfil.png" alt="">
        <a id="sair" href="../paginas/crud/logout.php">SAIR</a>
        <a id="saudacao">OI, <?= utf8_encode($perfil['nome']) ?>!</a>
    </div>
    <span>MEUS DADOS</span>
    <?php
        if(empty($perfil['foto'])){
    ?>

    <img id="foto-perfil" src="../imagens/neymar.jpg" alt="">
    
    <?php
        } else {
    ?>

    <img id="foto-perfil" src="crud/<?= $perfil['foto'] ?>" alt="">

    <?php
        }
    ?>

  </div>
  <div id="dados-meio" class="row no-margin-left-right">
    <div class="container no-padding-left-right padding-mobile">
        <div id="col-botoes" class="col-xs-12 no-padding-left-right">
            <form action="../paginas/crud/avatar-foto.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $perfil['id'] ?>">
                <input type="file" name="avatar" style="position: absolute; width: 280px; border-bottom: none; bottom: -51px; left: 50%; transform: translateX(-50%); z-index: 1;">
                <button id="botao-editar" type="submit" value="editar" name="action"><img src="../imagens/editar.png" alt=""></button>
                <button onclick="return confirm('Deseja mesmo excluir a foto?')" id="botao-cancelar" type="submit" value="excluir" name="action"><img src="../imagens/cancelar.png" alt=""></button>
            </form>
        </div>
        <form action="../paginas/crud/editar.php" method="post">
            <input type="hidden" name="id" value="<?= $perfil['id'] ?>">
            <div id="col-nome-perfil" class="col-xs-12 no-padding-left-right">
                <img src="../imagens/nome.png" alt="">
                <input type="text" name="nome" id="nome" placeholder="nome" value="<?= utf8_encode($perfil['nome']) ?>" required>
            </div>
            <div id="col-email-perfil" class="col-xs-12 no-padding-left-right">
                <img src="../imagens/email.png" alt="">
                <input type="email" name="login" id="email" placeholder="email" value="<?= $perfil['email'] ?>" required>
            </div>
            <div id="col-telefone-perfil" class="col-xs-12 no-padding-left-right">
                <img src="../imagens/telefone.png" alt="">
                <input type="tel" name="telefone" id="telefone" placeholder="telefone" value="<?= $perfil['telefone'] ?>" required>
            </div>
            <div id="col-aniversario-perfil" class="col-xs-12 no-padding-left-right">
                <img src="../imagens/aniversario.png" alt="">
                <input type="date" name="aniversario" id="aniversario" placeholder="aniversário" value="<?= $perfil['aniversario'] ?>" required>
            </div>
            <div id="col-senha-perfil" class="col-xs-12 no-padding-left-right">
                <img src="../imagens/senha.png" alt="">
                <input type="password" name="senha" id="password" placeholder="senha" value="" required>
            </div>
            <div id="col-cadastrar-perfil" class="col-xs-12 no-padding-left-right">
                <button type="submit" name="editar">SALVAR</button>
            </div>
        </form>
    </div>
  </div>

<?php
    require_once("../paginas/03-rodape.php");

    } else {
        header("Location:http://localhost/aiqsede/index.php");
    }
?>
  </body>

</html>
