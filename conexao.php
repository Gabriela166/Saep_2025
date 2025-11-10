<?php

$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "simulado_saep";

$conexao = new mysqli($servidor, $usuario, $senha, $banco);

if ($conexao->connect_error) {
    die("Falha na conexao: " . $conexao->connect_error);
}

$conexao->set_charset("utf8");

?>