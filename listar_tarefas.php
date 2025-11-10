<?php
require_once('conexao.php');

$stmt = $conexao->prepare("
    SELECT t.id_tarefa, t.descricao_tarefa, t.setor_tarefa, t.prioridade_tarefa, t.status_tarefa, u.nome_usuario
    FROM tarefas t
    LEFT JOIN usuarios u ON t.fk_id_usuario = u.id_usuario
    ORDER BY t.id_tarefa
");

$stmt->execute();
$resultado = $stmt->get_result();

$tarefas = $resultado->fetch_all(MYSQLI_ASSOC);
?>