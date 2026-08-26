<?php

include '../infra/connection.php';
$clientes = mysqli_query($conexao, "SELECT id, nome FROM clientes");


if(!isset($conexao) || $conexao === false){
    die("Erro: Conexão não estabelecida.");
}

$id = isset($_GET['id']) ? $_GET['id'] : 0;

$sql = "SELECT * FROM animais WHERE id = ?";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultadoAnimal = mysqli_stmt_get_result($stmt);
$animal = mysqli_fetch_assoc($resultadoAnimal);

if (!$animal) {
    die('Erro: Animal não encontrado.');
}

$clientes = mysqli_query($conexao, "SELECT * FROM clientes ORDER BY nome");
 
if(!$clientes){
    die('Erro: Não foi possível buscar os clientes.' . mysqli_error($conexao));
}

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $especie = $_POST['especie'];
    $raca = $_POST['raca'];
    $id_cliente = $_POST['id_cliente'];

    $sqlUpdate = "UPDATE animais SET nome = ?, especie = ?, raca = ?, id_cliente = ? WHERE id = ?";
    $stmt = mysqli_prepare($conexao, $sqlUpdate);
    mysqli_stmt_bind_param($stmt, "sssii", $nome, $especie, $raca, $id_cliente, $id);

    if(mysqli_stmt_execute($stmt)) {
        header("Location: cadastrar_animais.php");
        exit();
    } else {
        die('Erro: Não foi possível atualizar o animal.' . mysqli_error($conexao));
    }
}
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Animal</title>
</head>
<body>

<form action="" method="POST">
    <h1>Editar Animal:</h1>

    <input type="hidden" name="id" value="<?php echo $animal['id']; ?>">

    <label for="nome">Nome do Animal:</label>
    <input type="text" name="nome" id="nome" value="<?php echo htmlspecialchars($animal['nome']); ?>" required><br><br>

    <label for="especie">Especie do Animal:</label>
    <input type="text" name="especie" id="especie" value="<?php echo $animal['especie']; ?>" required><br><br>

    <label for="raca">Raça do Animal:</label>
    <input type="text" name="raca" id="raca" value="<?php echo htmlspecialchars($animal['raca']); ?>" required><br><br>

    <label for="id_cliente">Cliente:</label>
    <select name="id_cliente" id="id_cliente" required>
        <?php while ($row = mysqli_fetch_assoc($clientes)) { ?>
            <option value="<?php echo $row['id']; ?>" <?php echo ($row['id'] == $animal['id_cliente']) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($row['nome']); ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit">Editar</button>
</form>
<button type="button" onclick="window.location.href='../index.php'">Voltar</button>

</body>
</html>