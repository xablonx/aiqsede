<?php
    require_once("../../conexao/conexao.php");
    if(isset($_POST['entrar'])){
        $login = $_POST['login'];
        $senha = $_POST['senha'];
        
        $sqlLogin = "SELECT email,
                            senha 
                       FROM usuario
                      WHERE email = '$login'";
        $qryLogin = mysqli_query($conexao, $sqlLogin);
        $verificaLogin = mysqli_fetch_array($qryLogin);
        
        if(password_verify($senha, $verificaLogin['senha'])) {
            session_start();
            $_SESSION['login'] = $login;
            header("Location: http://localhost/aiqsede/paginas/perfil.php");
        } else {
            echo "<script>alert('Login e/ou senha incorretos')</script>";
            echo "<script>window.location.href='../../index.php'</script>";
        }
       
    } 
?>