<?php

require_once('conexao.php');

session_start();

$_NOME_USUARIO = $_POST['nomeUsuario'] ?? '';
$_EMAIL_USUARIO = $_POST['emailUsuario'] ?? '';

$stmt = $conexao->prepare("INSERT INTO usuarios (nomme_usuario, email_usuario) VALUES (?, ?)");
$stmt->bind_param("ss", $_NOME_USUARIO, $_EMAIL_USUARIO);

if ($stmt->execute()) {
    header ("Location: index.php");
    exit;
}else {
    echo "Erro ao inserir: " . $stmt->error;
}

$stmt->close();
$conexao->close();

?>