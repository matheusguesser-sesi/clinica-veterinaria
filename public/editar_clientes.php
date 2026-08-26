<?php


include '../infra/connection.php';

if (!isset($conexao) || $conexao === false) {
    die("Erro: Conexão não estabelecida.");
}

$id = isset($_GET['id']) ? $_GET['id'] : 0;

$sql = "SELECT * FROM clientes WHERE id = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultadoCliente = mysqli_stmt_get_result($stmt);
$cliente = mysqli_fetch_assoc($resultadoCliente);

if (!$cliente) {
    die('Erro: Cliente não encontrado.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];

    $sqlUpdate = "UPDATE clientes SET nome = ? WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sqlUpdate);
    mysqli_stmt_bind_param($stmt, "si", $nome, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: cadastrar_clientes.php");
        exit();
    } else {
        die('Erro: Não foi possível atualizar o cliente.' . mysqli_error($conexao));
    }
}
?>

<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente</title>
</head>
<body>

<form action="" method="POST">
    <h1>Editar Cliente:</h1>

    <input type="hidden" name="id" value="<?php echo $cliente['id']; ?>">

    <label for="nome">Nome do Cliente:</label>
    <input type="text" name="nome" id="nome" value="<?php echo htmlspecialchars($cliente['nome']); ?>" required><br><br>

    <button type="submit">Editar</button>
</form>
<button type="button" onclick="window.location.href='../index.php'">Voltar</button>

</body>
</html>