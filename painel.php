<?php
session_start();

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Painel</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>Mini iFood</h1>
</header>

<div class="container">

    <div class="painel-box">
        <h2>Bem-vindo, <?php echo $_SESSION["nome"]; ?> 👋</h2>

        <div class="painel-botoes">

            <a href="produtos/cadastrar.php" class="botao-card">Cadastrar Produto</a>

            <a href="produtos/listar.php" class="botao-card">Meus Produtos</a>

            <a href="editar_perfil.php" class="botao-card">Editar Perfil</a>

            <a href="logout.php" class="botao-sair">Sair</a>

        </div>
    </div>

</div>

</body>
</html>