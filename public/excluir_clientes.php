<?php

include "../infra/connection.php";

$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Verifica se existe algum animal vinculado a esse cliente
$sqlCheck = "SELECT COUNT(*) AS total FROM animais WHERE id_cliente = ?";
$stmtCheck = mysqli_prepare($conexao, $sqlCheck);
mysqli_stmt_bind_param($stmtCheck, 'i', $id);
mysqli_stmt_execute($stmtCheck);
$resultado = mysqli_stmt_get_result($stmtCheck);
$linha = mysqli_fetch_assoc($resultado);

if ($linha['total'] > 0) {
    echo "Não é possível excluir: este cliente possui {$linha['total']} animal(is) cadastrado(s).";
    echo "<br>Exclua ou reatribua os animais dele antes de excluir o cliente.";
    echo "<br><a href='cadastrar_clientes.php'>Voltar</a>";
    exit();
}

// Se não há animais vinculados, prossegue com a exclusão
$stmt = mysqli_prepare($conexao, "DELETE FROM clientes WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    echo "Cliente excluído com sucesso.";
    echo "<br><a href='cadastrar_clientes.php'>Voltar</a>";
} else {
    echo "Erro ao excluir cliente: " . mysqli_error($conexao);
}

mysqli_stmt_close($stmt);

?>