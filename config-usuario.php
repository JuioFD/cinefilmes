<?php

function buscarLogin($email, $senha, $conn) {
    $dados = "";

    $sql = "SELECT * FROM usuarios WHERE email = '$email' AND senha = '$senha'";

    $resultado = mysqli_query($conn, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $dados = mysqli_fetch_assoc($resultado);
    }
    return $dados;
}

function cadastrarUsuario($nomeUsuario, $email, $senha, $conn) {
    $sql = "INSERT INTO usuarios (nome_usuario, email, senha) VALUES ('$nomeUsuario', '$email', '$senha')";

    $resultado = mysqli_query($conn, $sql);

    return $resultado;
}

function buscarUsuario($id, $conn)
{
    $dados = "";

    $sql = "SELECT * FROM usuarios WHERE id = $id";
    $resultado = mysqli_query($conn, $sql);

    if (mysqli_num_rows($resultado) > 0) {
        $dados = mysqli_fetch_assoc($resultado);
    }
    return $dados;
}


?>
