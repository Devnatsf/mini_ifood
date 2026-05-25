<?php
include("conexao.php");

$id_usuario = $_GET["id"];

// BUSCAR RESTAURANTE
$sql_user = "SELECT * FROM usuario WHERE id_usuario = $id_usuario";
$res_user = $conn->query($sql_user);
$usuario = $res_user->fetch_assoc();

// BUSCAR PRODUTOS
$sql = "SELECT * FROM produto 
        WHERE id_usuario = $id_usuario 
        AND disponibilidade = 'disponivel'";

$resultado = $conn->query($sql);
?>

<link rel="stylesheet" href="style.css">

<h1 style="text-align:center;"><?php echo $usuario["nome_negocio"]; ?></h1>

<a href="index.php" class="botao-voltar">⬅ Voltar</a>

<div class="container">

<?php while($produto = $resultado->fetch_assoc()) { ?>

    <?php
    $imagem = "padrao.jpg";

    if ($produto["nome"] == "X-Burguer") {
        $imagem = "xburguer.jpg";
    } elseif ($produto["nome"] == "Açaí") {
        $imagem = "acai.jpg";
    } elseif ($produto["nome"] == "Refrigerante") {
        $imagem = "refrigerante.jpg";
    }  elseif ($produto["nome"] == "Gelo") {
        $imagem = "gelo.jpg";
    }
    ?>

    <div class="cardapio-item">

        <img src="imagens/<?php echo $imagem; ?>">

        <div class="cardapio-info">
            <h3><?php echo $produto["nome"]; ?></h3>
            <p><?php echo $produto["descricao"]; ?></p>
            <span class="categoria"><?php echo $produto["categoria"]; ?></span>
        </div>

        <div class="preco">
            R$ <?php echo $produto["preco"]; ?>
        </div>

    </div>

<?php } ?>

</div>