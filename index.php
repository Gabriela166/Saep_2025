<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciamento de Tarefas</title>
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
    max-width: 500px;
    margin: 40px auto; /* centers horizontally */
    background-color: #ffffff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-align: center;
}

form {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-top: 20px;
}

input[type="text"] {
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 16px;
}

button {
    padding: 10px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}

button.azul {
    background-color: #0056b3;
    color: #ffffff;
}

button.azul:hover {
    background-color: #00408a;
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

        <h2>Cadastro de Usuários:</h2>

        <form action="cadastrar_usuario.php" method="POST" onsubmit="return confirm('Deseja realizar este cadastro?')">
            <label>Nome:</label>
            <input type="text" name="nomeUsuario" required>

            <label>E-mail:</label>
            <input type="text" name="emailUsuario">

            <button type="submit" class="azul branco">Cadastrar</button> 
        </form>
    </main>
</body>
</html>