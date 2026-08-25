<?php

include '../infra/connection.php';
if(!isset($conexao) || $conexao === false) {
    die("Erro na conexão com o banco: " . $conexao->connect_error);
}

$clientes = mysqli_query($conexao, "SELECT id, nome FROM clientes");

$animais = mysqli_query($conexao, "SELECT animais.id, animais.nome, animais.especie, animais.raca,
               clientes.nome AS cliente
        FROM animais
        INNER JOIN clientes ON animais.id_cliente = clientes.id
        ORDER BY animais.id DESC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $especie = $_POST['especie'];
    $raca = $_POST['raca'];
    $id_cliente = $_POST['id_cliente'];

    $sql = "INSERT INTO animais (nome, especie, raca, id_cliente) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conexao, $sql);
    $stmt->bind_param("sssi", $nome, $especie, $raca, $id_cliente);

    if ($stmt === false) {
        die ("Erro ao preparar a consulta: " . mysqli_error($conexao));
    }

    mysqli_stmt_bind_param($stmt, "sssi", $nome, $especie, $raca, $id_cliente);

    if (mysqli_stmt_execute($stmt)) {
        echo "Animal cadastrado com sucesso!";
        echo "<br><a href='cadastrar_animais.php'>Voltar</a>";
        exit();
    } else {
        die("Erro ao cadastrar animal: " . mysqli_error($conexao));
    }

    my_sqli_stmt_close($stmt);
}


?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetXop</title>
    <link rel="stylesheet" href="style/styles.css">
</head>

<body>

    <header>
        <h1>​Cadastro de Animais​</h1>
    </header>

    <main>

        <h2>Adicione um Novo Animal!</h2>

        <form action="" method="POST">

            <label for="nome">Nome do animal:</label>
            <input type="text" id="nome" name="nome" required>
            <br>

            <label for="especie">Espécie:</label>
            <input type="text" id="especie" name="especie" required>
            <br>

            <label for="raca">Raça:</label>
            <input type="text" id="raca" name="raca" required>
            <br>

            <label for="id_cliente">Cliente:</label>
            <select id="id_cliente" name="id_cliente" required>
                <option value="">Selecione um cliente</option>

                <?php while ($cliente = mysqli_fetch_assoc($clientes)) { ?>
                    <option value="<?php echo $cliente["id"]; ?>">
                        <?php echo htmlspecialchars($cliente["nome"]); ?>
                    </option>
                <?php } ?>

            </select>

            <br>

            <button type="submit">Cadastrar Animal</button>

        </form>


        <div>

            <h2>Animais Cadastrados</h2>

            <table>

                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Espécie</th>
                    <th>Raça</th>
                    <th>Cliente</th>
                    <th>Ações</th>
                </tr>

                <?php while ($animal = mysqli_fetch_assoc($animais)) { ?>

                    <tr>

                        <td>
                            <?php echo $animal["id"]; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($animal["nome"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($animal["especie"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($animal["raca"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($animal["cliente"]); ?>
                        </td>

                        <td>
                            <a href="public/editar_animal.php?id=<?php echo $animal["id"]; ?>">
                                Editar
                            </a>

                            <a href="public/excluir_animal.php?id=<?php echo $animal["id"]; ?>"
                               onclick="return confirm('Tem certeza que deseja excluir este animal?');">
                                Excluir
                            </a>
                        </td>

                    </tr>

                <?php } ?>

            </table>

        </div>

    </main>

    <footer>

    </footer>

</body>

</html>