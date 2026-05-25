<?php
session_start();
include("conexao.php");

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION["id_usuario"];

// BUSCAR DADOS DO USUÁRIO
$sql = "SELECT * FROM usuario WHERE id_usuario = $id_usuario";
$resultado = $conn->query($sql);
$usuario = $resultado->fetch_assoc();

// ATUALIZAR
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $nome_negocio = $_POST["nome_negocio"];

    $sql = "UPDATE usuario SET 
            nome='$nome',
            nome_negocio='$nome_negocio'
            WHERE id_usuario = $id_usuario";

    if ($conn->query($sql) === TRUE) {
        header("Location: painel.php");
        exit();
    } else {
        echo "Erro ao atualizar!";
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="form-container">

    <div class="form-box">
        <h2>👤 Editar Perfil</h2>

        <form method="POST">

            <input type="text" name="nome" value="<?php echo $usuario["nome"]; ?>" placeholder="Seu nome">

            <input type="text" name="nome_negocio" value="<?php echo $usuario["nome_negocio"]; ?>" placeholder="Nome do negócio">

            <button type="submit">💾 Salvar Alterações</button>

        </form>

        <a href="painel.php">⬅ Voltar</a>

    </div>

</div>