<?php
session_start();
include("../conexao.php");

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../login.php");
    exit();
}

$id_usuario = $_SESSION["id_usuario"];
$id = $_GET["id"];

$sql = "DELETE FROM produto WHERE id_produto = $id AND id_usuario = $id_usuario";

if ($conn->query($sql) === TRUE) {
    header("Location: listar.php");
} else {
    echo "Erro ao excluir!";
}
?>