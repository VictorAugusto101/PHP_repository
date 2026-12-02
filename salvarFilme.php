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

$id     = filter_var($_POST['filme'] ?? '', FILTER_VALIDATE_INT);
$nome   = trim($_POST['nome'] ?? '');
$ano    = filter_var($_POST['ano'] ?? '', FILTER_VALIDATE_INT);
$genero = filter_var($_POST['genero'] ?? '', FILTER_VALIDATE_INT);

$anoMinimo = 1888;
$anoMaximo = (int)date('Y') + 1;

if ($id === false || $nome === '' || $ano === false || $genero === false) {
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

$stmt = $conn->prepare("UPDATE filmes SET nome = ?, ano = ?, genero = ? WHERE filme = ?");

if (!$stmt) {
    die('Falha ao preparar o SQL: ' . $conn->error);
}

// s = nome, i = ano, i = genero, i = filme
$stmt->bind_param("siii", $nome, $ano, $genero, $id);

// A partir do PHP 8.1, o mysqli lança uma exceção (mysqli_sql_exception)
// quando o execute() falha, em vez de retornar false.
try {
    $stmt->execute();
    header('Location: cadastroFilmes.php');
    exit;
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1452) {
        die('Gênero selecionado não existe.');
    }

    die('Erro ao atualizar: ' . $e->getMessage());
}
?>