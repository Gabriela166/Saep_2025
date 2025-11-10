<?php

require_once('conexao.php');

session_start();

if (!isset(S_SESSION["conectado"]) || $_SESSION["conectado"] != true) {
    header("Location: index.php");
    exit;
}

$pkAtividade = $_POST['pkAtividade'] ?? '';
$descricaoAtividade = trim($_POST['descricaoAtividade'] ?? '');

$stmt = $conecxao->prepare("UPDATE atividades SET descricao_atividade = ? WHERE pk_atividade = ?");
$stmt->bind_param("sii", $descricaoAtividade, $pkAtividade, $_SESSION['pk_turma']);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        header("Location: atividades.php?sucesso=editado");
        exit;
    } else {
        echo "Nenhuma alteração foi realizada. Verifique se a atividade existe e se permenece a turma.";
    }
} else {
    echo "Erro ao editar: " . $stmt->error;
}

$stmt->close();
$conexao->close();

?>

