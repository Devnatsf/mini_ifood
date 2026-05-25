<?php
include("conexao.php");

$sql = "SELECT * FROM usuario";
$resultado = $conn->query($sql);
?>

<link rel="stylesheet" href="style.css">

<header class="topo">
    <h1>🍔 Mini iFood</h1>

    <div class="topo-botoes">
        <a href="login.php" class="btn-topo">Login</a>
        <a href="cadastro.php" class="btn-topo-outline">Cadastrar</a>
    </div>
</header>

<div class="container">

    <h2 style="text-align:center;">🍽 Restaurantes disponíveis</h2>

    <?php while($user = $resultado->fetch_assoc()) { ?>
        <div class="card">
            <h3><?php echo $user["nome_negocio"]; ?></h3>

            <a class="botao" href="cardapio.php?id=<?php echo $user["id_usuario"]; ?>">
                Ver Cardápio
            </a>
        </div>
    <?php } ?>

</div>