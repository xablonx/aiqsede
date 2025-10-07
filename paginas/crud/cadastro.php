<?php
    require_once("../../conexao/conexao.php");
    if(isset($_POST['cadastro'])){
        $nome = utf8_decode($_POST['nome']);
        $login = $_POST['login'];
        $telefone = $_POST['telefone'];
        $aniversario = $_POST['aniversario'];
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

        $verificaEmail = mysqli_num_rows(mysqli_query($conexao, "SELECT email FROM usuario WHERE email = '$login'"));
        if($verificaEmail > 0) {
            echo "<script>alert('E-mail já cadastrado no sistema')</script>";
        } else {
            $insert = "INSERT INTO usuario (nome, email, telefone, aniversario, senha) 
                            VALUES ('$nome', '$login', '$telefone', '$aniversario', '$senha')";
            if(mysqli_query($conexao, $insert)) {
                echo "<script>alert('Usuário cadastrado com sucesso!');</script>";
            } else {
                echo "<script>alert('Não foi possível realizar o cadastro');</script>";
            }
        }
        echo "<script>window.location = '../../index.php'</script>";
    }
?>