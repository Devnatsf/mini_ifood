<?php
session_start();
include("../conexao.php");

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

$id_usuario = $_SESSION["id_usuario"];

$sql = "SELECT * FROM produto WHERE id_usuario = $id_usuario";
$resultado = $conn->query($sql);
?>

<link rel="stylesheet" href="../style.css">

<h2 style="text-align:center;">📋 Meus Produtos</h2>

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
    } elseif ($produto["nome"] == "Gelo") {
        $imagem = "gelo.jpg";
    }
    ?>

    <div class="produto-card">

        <img src="../imagens/<?php echo $imagem; ?>">

        <div class="produto-info">
            <h3><?php echo $produto["nome"]; ?></h3>
            <p><?php echo $produto["descricao"]; ?></p>
            <p><strong>R$ <?php echo $produto["preco"]; ?></strong></p>
        </div>

        <div class="produto-acoes">
            <a href="editar.php?id=<?php echo $produto["id_produto"]; ?>" class="btn-editar">✏️ Editar</a>
            <a href="excluir.php?id=<?php echo $produto["id_produto"]; ?>" class="btn-excluir">🗑 Excluir</a>
        </div>

    </div>

<?php } ?>

</div>

<a href="../painel.php" style="display:block; text-align:center; margin-top:20px;">⬅ Voltar</a>