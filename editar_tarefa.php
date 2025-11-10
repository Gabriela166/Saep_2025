<?php

require_once('conexao.php');
require_once('listar_usuarios.php');

$ID_TAREFA = $_GET['id'] ?? '';

$stmt = $conexao->prepare("SELECT t.id_tarefa, t.descricao_tarefa, t_setor_tarefa, t.fk_id_usuario, t.prioridade_tarefa, t.status_tarefa FROM tarefas t WHERE t.id_tarefa = ?");

$stmt->bind_param("i", $ID_TAREFA);
$stmt->execute();
$stmt = $stmt->get_result();
$tarefa = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $DESCRICAO_TAREFA = trim($_POST['descricaoTarefa'] ?? '');
    $SETOR_TAREFA = trim($_POST['setorTarefa'] ?? '');
    $USUARIO_RESPONSAVEL = trim($_POST['usuarioResponsavel'] ?? '');
    $PRIORIDADE_TAREFA = trim($_POST['prioridadeTarefa'] ?? '');
    $_STATUS_TAREFA = trim($_POST['statusTarefa'] ?? '');
    $_ID_TAREFA = $_POST['idTarefa'];

    $stmt = $conexao->prepare("
        UPDATE tarefas
        SET descricao_tarefa = ?, 
            setor_tarefa = ?,
            fk_id_usuario = ?,
            prioridade_tarefa = ?,
            status_tarefa = ?
        WHERE id_tarefa = ?
    ");
    $stmt->bind_param(
        "ssissi",
        $DESCRICAO_TAREFA,
        $SETOR_TAREFA,
        $USUARIO_RESPONSAVEL,
        $PRIORIDADE_TAREFA,
        $STATUS_TAREFA,
        $ID_TAREFA
    );
    $stmt->execute();

    echo "<p>Tarefa atualizada com sucesso!</p>";
    $tarefa['descricao_tarefa'] = $_DESCRICAO_TAREFA;
    $tarefa['setor_tarefa'] = $_SETOR_TAREFA;
    $tarefa['fk_id_usuario'] = $USUARIO_RESPONSAVEL;
    $tarefa['prioridade_tarefa'] = $PRIORIDADE_TAREFA;
    $tarefa['status_tarefa'] = $_STATUS_TAREFA;

    header("Location: cards.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Tarefas</title>
</head>

<style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f0f2f5;
    }

    nav {
        background-color: #0056b3;
        color: #ffffff;
        padding: 15px, 30px;
    }

    nav ul {
        display: flex;
        list-style: none;
        gap: 40px;
        margin: 0;
        padding: 0;
        align-items: center;
    }

    nav ul li a {
        color: #ffffff;
        text-decoration: none;
    }

    .container {
        max-width: 900px;
        margin: 40px auto;
        background-color: #ffffff;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    body {
        font-family: "Segoe UI", Arial, sans-serif;
        background-color: #f0f2f5;
        margin: 0;
        padding: 0;
    }

    .kanban-container {
        display: flex;
        gap: 20px;
        padding: 20px;
        justify-content: space-between;
    }

    .kanban-column {
        flex: 1;
        background-color: #e9ecef;
        border-radius: 10px;
        padding: 15px;
        min-height: 400px;
    }

    .kanban-column h2 {
        text-align: center;
        margin-bottom: 15px;
    }

    .kanban-card {
        background-color: #ffffff;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 10px;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
    }

    /* color-code by priority */
    .kanban-card.baixa {
        border-left: 5px solid #28a745;
    }

    .kanban-card.media {
        border-left: 5px solid #ffc107;
    }

    .kanban-card.alta {
        border-left: 5px solid #dc3545;
    }

    /* The dropdown container */
    .dropdown {
        float: left;
        overflow: hidden;
    }

    /* Dropdown button */
    .dropdown .dropbtn {
        font-size: 16px;
        border: none;
        outline: none;
        color: white;
        padding: 14px 16px;
        background-color: inherit;
        font-family: inherit;
        margin: 0;
    }

    /* Dropdown content (hidden by default) */
    .dropdown-content {
        display: none;
        position: absolute;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px, 16px, 0px, rgba(0, 0, 0, 0.2);
        z-index: 1;
    }

    /* Links inside the dropdown */
    .dropdown content a {
        float: none;
        color: black;
        padding: 12px 16px;
        text-decoration: none;
        display: block;
        text-align: left;
    }

    /* Add a grey background color to dropdown links on hover */
    .dropdown-content a:hover {
        background-color: #ddd;
    }

    /* Show the dropdown menu on hover */
    .dropdown:hover .dropdown-content {
        display: block;
    }

    .car-buttons {
        display: flex;
        gap: 10px;
        margin-top: 10px;
        justify-content: center;
    }

    .edit-button {
        text-decoration: none;
        padding: 5px 10px;
        background-color: #007bff;
        color: white;
        border-radius: 5px;
        font-size: 0.9em;
    }

    .delete-button {
        text-decoration: none;
        padding: 5px 10px;
        background-color: #dc3545;
        color: white;
        border-radius: 5px;
        font-size: 0.9em;
    }
</style>
</body>

<nav class="azul branco">
    <ul>
        <li><strong>Gerenciamento de Tarefas</strong></li>
        <li><a href="index.php" class="branco">Cadastro de Usuários</a></li>
        <li><a href="cadastro_tarefa_php" class="branco">Cadastro de Tarefas</a></li>
        <div class="dropdown">
            <button class="dropbtn">Gerenciar Tarefas
                <i class="fa fa-caret-down"></i>
            </button>
            <div class="dropdown-content">
                <a href="cards.php">Cards</a>
                <a href="tabela.php">Tabela</a>
            </div>
        </div>
    </ul>
</nav>

<main class="container">
    <h1>Editar Tarefa</h1>

    <form id="editarTarefaForm" form action="editar_tarefa.php?id=<?= $ID_TAREFA ?>" method="POST" onsubmit="return confirm('Deseja realmente salvar as alterações?')">

        <!-- Para o ID da tarefa não aparecer -->
        <input type="hidden" name="idTarefa" value="<?= $tarefa['id_tarefa'] ?>">

        <label>Descrição:</label>
        <input type="text" name="descricaoTarefa" value="<?= htmlspecialchars($tarefa['descricao_tarefa']) ?>" required>

        <label>Setor:</label>
        <input type="text" name="setorTarefa" value="<?= htmlspecialchars($tarefa['setor_tarefa']) ?>" required>

        <label>Usuário Responsável:</label>
        <select name="usuarioResponsavel" required>
            <option value="">Selecione</option>
            <?php foreach ($usuarios as $u): ?>
                <option value="<?= $u['id_usuario'] ?>" <?= $tarefa['fk_id_usuario'] == $u['id_usuario'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($u['nome_usuario']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Prioridade:</label>
        <select name="prioridadeTarefa" required>
            <?php
            $prioridades = ['baixa' => 'Baixa', 'media' => 'Média', 'alta' => 'Alta'];
            foreach ($prioridades as $key => $val): ?>
                <option value="<?= $key ?>" <?= $tarefa['prioridade_tarefa'] == $key ? 'selected' : '' ?>><?= $val ?></option>
            <?php endforeach; ?>
        </select>

        <label>Status:</label>
        <select name="statusTarefa" required>
            <?php
            $statusList = ['a_fazer' => 'A Fazer', 'fazendo' => 'Fazendo', 'feito' => 'Feito'];
            foreach ($statusList as $key => $val): ?>
                <option value="<?= $key ?>" <?= $tarefa['status_tarefa'] == $key ? 'selected' : '' ?>><?= $val ?></option>
            <?php endforeach; ?>
        </select>

        <input type="submit" value="Salvar">
        <a href="gerenciar_tarefas.php"><input type="button" value="Cancelar"></a>
    </form>
</main>

<script>
    function confirmarSalvar() {
        // Show confirmation pop-up
        if (confirm('Deseja realmente salvar as alterações?')) {
            // Let the form submit normally
            // After submit, redirect happens in PHP using header() instead
            return true;
        } else {
            // Cancel submission
            return false;
        }
    }
</script>

</body>

</html>