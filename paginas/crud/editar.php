<?php
    require_once("../../conexao/conexao.php");
    if(isset($_POST['editar'])){
        $id = (int) $_POST['id'];
        $nome = $_POST['nome'];
        $email = $_POST['login'];
        $telefone = $_POST['telefone'];
        $aniversario = $_POST['aniversario'];
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

        $update = "UPDATE usuario 
                      SET nome = '$nome',
                          email = '$email',
                          telefone = '$telefone',
                          aniversario = '$aniversario',
                          senha = '$senha'
                    WHERE id = $id";
        if(mysqli_query($conexao, $update)) {
            echo "<script>alert('Alteração realizada com sucesso!');</script>";
        } else {
            echo "<script>alert('Não foi possível realizar a alteração!');</script>";
        }

        echo "<script>window.location = '../perfil.php';</script>";
    }
?>