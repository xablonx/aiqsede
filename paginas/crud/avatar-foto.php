<?php
    require_once("../../conexao/conexao.php");
    $id = (int) $_POST['id'];
    if($_POST['action'] == "editar"){
        if(!empty($_FILES['avatar']['name'] && $_FILES['avatar']['size'] > 0)) {

            $fotoAntiga = mysqli_query($conexao, "SELECT foto FROM usuario WHERE id = $id");
            if(mysqli_num_rows($fotoAntiga) > 0) {
                $foto = mysqli_fetch_assoc($fotoAntiga);
                unlink($foto['foto']);
            }

            $arquivo_temporario = $_FILES['avatar']['tmp_name'];
            $arquivo = basename($_FILES['avatar']['name']);
            $diretorio = "fotos_avatar";
            $caminho_arquivo = $diretorio . "/" . $arquivo;
            $upload = move_uploaded_file($arquivo_temporario, $caminho_arquivo);

            $insertFoto = "UPDATE usuario SET foto = '$caminho_arquivo' WHERE id = $id";
            
            if($upload && mysqli_query($conexao, $insertFoto)) {
                echo "<script>alert('Foto cadastrada com sucesso!');</script>";
            } else {
                echo "<script>alert('Não foi possível cadastrar a foto!');</script>";
            }
            
        } else {
            echo "<script>alert('Selecione um arquivo válido para upload');</script>";
        }

    } else if($_POST['action'] == "excluir") {
        
        $foto = mysqli_query($conexao, "SELECT foto FROM usuario WHERE id = $id");
        if(mysqli_num_rows($foto) > 0) {
            $foto = mysqli_fetch_assoc($foto);
            $apagar = unlink($foto['foto']);
        }

        $delete = "UPDATE usuario SET foto = NULL WHERE id = $id";

        if($apagar && mysqli_query($conexao, $delete)) {
            echo "<script>alert('Foto excluída com sucesso!');</script>";
        }
    }

    echo "<script>window.location = '../perfil.php';</script>";
?>