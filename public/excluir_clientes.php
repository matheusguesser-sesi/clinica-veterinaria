<?php

include "../infra/connection.php";

$id = $_GET['id'];

$stmt = mysqli_prepare($conexao, "DELETE FROM clientes WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);

if (mysqli_stmt_execute($stmt)) {
    echo "Cliente excluído com sucesso.";
    echo "<br><a href='../index.php'>Voltar</a>";
} else {
    echo "Erro ao excluir cliente: " . mysqli_error($conexao);
}

mysqli_stmt_close($stmt);

?>