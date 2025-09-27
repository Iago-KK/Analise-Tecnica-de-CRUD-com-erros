<?php
// Exclusão com risco de SQL Injection e sem confirmação
include("conexao.php");

session_start();

$id = $_GET["id"]; //NÃO CONSEGUI RESOLVER ESTE PROBLEMA
$sql = "DELETE FROM usuarios WHERE id = $id";

mysqli_query($conn, $sql);

header("Location: index.php");
?>