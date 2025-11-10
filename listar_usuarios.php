<?php

require_once('conexao.php');

$stmt = $conexao->prepare("SELECT id_usuario, nome_usuario FROM usuarios");
$stmt->execute();
$resultado = $stmt->get_result();

$usuarios = $resuktado->FETCH_ALL(MYSQLI_ASSOC);
?>