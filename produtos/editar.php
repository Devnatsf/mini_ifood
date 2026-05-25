<?php
session_start();
include("../conexao.php");

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

$id_usuario = $_SESSION["id_usuario"];
$id = $_GET["id"];

// BUSCAR PRODUTO
$sql = "SELECT * FROM produto WHERE id_produto = $id AND id_usuario = $id_usuario";
$resultado = $conn->query($sql);
$produto = $resultado->fetch_assoc();

// ATUALIZAR
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $categoria = $_POST["categoria"];
    $preco = $_POST["preco"];
    $disponibilidade = $_POST["disponibilidade"];

    $sql = "UPDATE produto SET 
            nome='$nome',
            descricao='$descricao',
            categoria='$categoria',
            preco='$preco',
            disponibilidade='$disponibilidade'
            WHERE id_produto=$id AND id_usuario=$id_usuario";

    if ($conn->query($sql) === TRUE) {
        header("Location: listar.php");
        exit();
    } else {
        echo "Erro ao atualizar!";
    }
}
?>

<link rel="stylesheet" href="../style.css">

<div class="form-container">

    <div class="form-box">
        <h2>✏️ Editar Produto</h2>

        <form method="POST">

            <input type="text" name="nome" value="<?php echo $produto["nome"]; ?>">

            <input type="text" name="descricao" value="<?php echo $produto["descricao"]; ?>">

            <input type="text" name="categoria" value="<?php echo $produto["categoria"]; ?>">

            <input type="number" step="0.01" name="preco" value="<?php echo $produto["preco"]; ?>">

            <select name="disponibilidade">
                <option value="disponivel">Disponível</option>
                <option value="indisponivel">Indisponível</option>
            </select>

            <button type="submit">💾 Salvar Alterações</button>

        </form>

        <a href="listar.php">⬅ Voltar</a>

    </div>

</div>