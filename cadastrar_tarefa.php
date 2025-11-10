<?php

require_once('conexao.php');

session_start();

$DESCRICAO_TAREFA = $_POST['descricaoTarefa'] ?? '';
$SETOR_TAREFA = $_POST['setorTerefa'] ?? '';
$USUARIO_RESPONSAVEL = $_POST['usuarioResponsavel'] ?? '';
$PRIORIDADE_TAREFA = $_POST['prioridadeTarefa'] ?? '';
$STATUS_TAREFA = $_POST['statusTarefa'] ?? '';

$stmt = $conexao->prepare("INSERT INTO tarefas (descricao_tarefa, setor_tarefa, fk_id_usuario, prioridade_tarefa, status_tarefa) VALUES (?, ?,?,?,?)");
$stmt->BIND_PARAM("ssiss", $DESCRICAO_TAREFA, $SETOR_TAREFA, $USUARIO_RESPONSAVEL, $PRIORIDADE_TAREFA, $STATUS_TAREFA);

if ($stmt->execute()) {
    header("Location: index.php");
    exit;
}else {
    echo "Erro ao inserir: " . $stmt->error;   
}

$stmt->close();
$conexao->close();

?>
