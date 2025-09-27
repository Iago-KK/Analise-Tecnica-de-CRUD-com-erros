<?php
// Listagem com erro de lógica (ordem incorreta e falta de conexão)
include("conexao.php");

session_start();

$sql = "SELECT * FROM usuarios"; // Erro de SQL: FORM ao invés de FROM
$resultado = mysqli_query($conn, $sql);

echo "<h1>Lista de Usuários</h1>";

while ($linha = mysqli_fetch_array($resultado)) {

    echo "Nome: " . $linha['nome'] . "<br>";
    echo "Email: " . $linha['email'] . "<br>";
    echo "<a href='editar.php'>Editar</a> <br>";
    echo "<a href='excluir.php'>Excluir</a> <br> <br>";

}
?>

<a href='cadastrar.php'>Cadastrar novo</a>