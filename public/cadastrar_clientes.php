<?php

include '../infra/connection.php';
$clientes = mysqli_query($conexao, "SELECT id, nome FROM clientes ORDER BY nome");


if(!isset($conexao) || $conexao === false) {
    die("Erro: Conexão com o banco de dados não estabelecida.");
}



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = ($_POST['nome']);


    $sql = "INSERT INTO clientes (nome) VALUES (?)";
    $stmt = mysqli_prepare($conexao, $sql);

    if ($stmt === false) {
        die("Erro ao preparar consulta: " . mysqli_error($conexao));
    }

    mysqli_stmt_bind_param($stmt, "s", $nome);

    if (mysqli_stmt_execute($stmt)) {
        echo "Cliente cadastrado com sucesso!";
        echo "<br><a href='cadastrar_clientes.php'>Voltar</a>";
        exit();
    } else {
        die("Erro ao cadastrar cliente: " . mysqli_error($conexao));
    }

    mysqli_stmt_close($stmt);
}



?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Cadastrar Clientes</title>    <link rel="stylesheet" href="../css/style.css">

</head>
<body>

        <header>
            <h1>Cadastro de Clientes</h1>
        </header>
     

    <form action="../public/cadastrar_clientes.php" method="POST">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" required><br> <br>

        <input type="submit" value="Cadastrar">

    </form>

    <button onclick="window.location.href='index.php'"> Voltar </button>

    <div>

            <h2>Clientes Cadastrados</h2>

            <table>

                <tr>
                    <th>ID</th>
                    <th>Nome</th>


                </tr>

                <?php while ($cliente = mysqli_fetch_assoc($clientes)) { ?>

                    <tr>

                        <td>
                            <?php echo $cliente["id"]; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($cliente["nome"]); ?>
                        </td>

                        <td>
                            <a href="public/editar_cliente.php?id=<?php echo $cliente["id"]; ?>">
                                Editar
                            </a>

                            <a href="public/excluir_cliente.php?id=<?php echo $cliente["id"]; ?>"
                               onclick="return confirm('Tem certeza que deseja excluir este cliente?');">
                                Excluir
                            </a>
                        </td>

                    </tr>

                <?php } ?>

            </table>

        </div>

</body>
</html>