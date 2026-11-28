<?php
session_start();

if (!isset($_SESSION['cpf'])) {
    header('Location: index.php');
    exit;
}

include("conexao.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Requisição inválida.');
}

$nome   = trim($_POST['nome'] ?? '');
$ano    = filter_var($_POST['ano'] ?? '', FILTER_VALIDATE_INT);
$genero = filter_var($_POST['genero'] ?? '', FILTER_VALIDATE_INT);

$anoMinimo = 1888;
$anoMaximo = (int)date('Y') + 1;

if ($nome === '' || $ano === false || $genero === false) {
    die('Preencha todos os campos corretamente.');
}

if (mb_strlen($nome) < 2 || mb_strlen($nome) > 100) {
    die('Nome do filme inválido. Deve ter entre 2 e 100 caracteres.');
}

if ($ano < $anoMinimo || $ano > $anoMaximo) {
    die("Ano inválido. Deve estar entre {$anoMinimo} e {$anoMaximo}.");
}

if ($genero <= 0) {
    die('Gênero inválido.');
}


$stmt = $conn->prepare("INSERT INTO filmes (nome, ano, genero) VALUES (?, ?, ?)");

if (!$stmt) {
    die('Falha ao preparar o SQL: ' . $conn->error);
}


$stmt->bind_param("sii", $nome, $ano, $genero);

if ($stmt->execute()) {
    header('Location: cadastroFilmes.php');
    exit;
} else {
    echo 'Erro ao cadastrar: ' . $stmt->error;
}
?>