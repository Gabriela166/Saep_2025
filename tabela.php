<?php
$prioridadeMap = [
    'baixa' => 'Baixa',
    'media' => 'Média',
    'alta' => 'Alta'
];

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabelas</title>
    <link rel="stylesheet" href="../css/style.css">
  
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
    padding: 15px 30px;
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
    margin: 40px auto; /* centers the container horizontally */
    background-color: #ffffff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-align: center;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px 15px;
    border: 1px solid #ddd;
}

th {
    background-color: #0056b3;
    color: #ffffff;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}

.btn {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 20px;
    background-color: #0056b3;
    color: #ffffff;
    text-decoration: none;
    border-radius: 6px;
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
  font-family: inherit; /* Important for vertical align on mobile phones */
  margin: 0; /* Important for vertical align on mobile phones */
}

/* Dropdown content (hidden by default) */
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f9f9f9;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}

/* Links inside the dropdown */
.dropdown-content a {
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

.card-buttons {
    display: flex;
    gap: 10px;
    margin-top: 10px;
}


</style>


</head>

<body>
    <nav class="azul branco">
        <ul>
            <li><strong>Gerenciamento de Tarefas</strong></li>
            <li><a href="index.php" class="branco">Cadastro de Usuários</a></li>
            <li><a href="cadastro_tarefas.php" class="branco">Cadastro de Tarefas</a></li>            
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
        <h1>Bem-vindo ao Gerenciador de Tarefas</h1>
        <p>Use este sistema para gerenciar suas tarefas diárias de forma eficiente.</p> 

        <h2>Gerenciamento de Tarefas:</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Descrição</th>
                <th>Setor</th>
                <th>Usuário Responsável</th>
                <th>Prioridade</th>
                <th>Status</th>
            </tr>
            <?php 
            include("listar_tarefas.php");
            foreach($tarefas as $linha): ?>
            <tr>
                <td><?= $linha['id_tarefa'] ?></td>
                <td><?= $linha['descricao_tarefa'] ?></td>
                <td><?= $linha['setor_tarefa'] ?></td>
                <td><?= $linha['nome_usuario'] ?></td>
                <td><?= $prioridadeMap[$linha['prioridade_tarefa']] ?></td>
                <td><?= ucwords($linha['status_tarefa']) ?></td>
    </tr>
    <?php endforeach; ?>
        </table>



        <a class="btn" href="cadastrar_tarefa.php">+ Cadastrar Tarefa</a>
    </main>
</body>