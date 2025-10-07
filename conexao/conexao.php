<?php
    $hostname = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'teste';
    $conexao = mysqli_connect($hostname, $username, $password);
    mysqli_select_db($conexao, $database);

    if (!$conexao) {
        echo "Error: Falha ao conectar-se com o banco de dados MySQL." . PHP_EOL;
        echo "Debugging errno: " . mysqli_connect_errno() . PHP_EOL;
        echo "Debugging error: " . mysqli_connect_error() . PHP_EOL;
        exit;
    }
 
    // echo "Sucesso ao conectar-se com a base de dados MySQL.";
 
    //mysqli_close($conexao);
?>