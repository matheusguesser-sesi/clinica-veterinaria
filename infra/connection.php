<?php

$host = "localhost";
$user = "root";
$senha = "root";
$banco = "animais_clinica";

$conexao = new mysqli($host, $user, $senha, $banco);

if ($conexao->connect_error) {
    die("Erro na conexão com o banco: " . $conexao->connect_error);
};

$conexao->set_charset("utf8mb4");

?>