<?php
session_start();

if (!isset($_SESSION['cpf'])) {
    header('Location: index.php');
    exit;
}

include("conexao.php");

$cpf         = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
$senha       = $_POST['senha'] ?? '';
$nome        = trim($_POST['nome'] ?? '');
$cpfAnterior = preg_replace('/\D/', '', $_POST['cpfAnterior'] ?? '');


// ========================================
// FUNÇÃO PARA VALIDAR CPF
// ========================================

// Validação simples: exige apenas 11 números, sem calcular
// os dígitos verificadores.
function validarCPF($cpf)
{
    return preg_match('/^[0-9]{11}$/', $cpf) === 1;
}


// ========================================
// VALIDAR CAMPOS OBRIGATÓRIOS
// ========================================

if ($cpf === '' || $nome === '' || $cpfAnterior === '') {
    die('Erro: nenhum campo obrigatório pode ficar vazio.');
}


// ========================================
// VALIDAR CPF ATUAL E NOVO CPF
// ========================================

if (!ctype_digit($cpfAnterior) || strlen($cpfAnterior) !== 11) {
    die('Erro: o CPF atual é inválido.');
}

if (!validarCPF($cpf)) {
    die('Erro: informe um CPF válido.');
}


// ========================================
// VALIDAR TAMANHO DOS CAMPOS
// ========================================

if (strlen($cpf) > 11 || mb_strlen($nome) > 100 || strlen($senha) > 50) {
    die('Erro: um dos campos excede o limite permitido.');
}


// ========================================
// VALIDAR SENHA (OPCIONAL NA ALTERAÇÃO)
// ========================================

// Se a senha estiver vazia, mantém a senha anterior.
if ($senha !== '') {

    if (strlen($senha) < 6) {
        die('Erro: a senha deve possuir pelo menos 6 caracteres.');
    }

    if (!preg_match('/[A-Z]/', $senha)) {
        die('Erro: a senha deve possuir pelo menos uma letra maiúscula.');
    }

    if (!preg_match('/[a-z]/', $senha)) {
        die('Erro: a senha deve possuir pelo menos uma letra minúscula.');
    }

    if (!preg_match('/[0-9]/', $senha)) {
        die('Erro: a senha deve possuir pelo menos um número.');
    }

    if (!preg_match('/[^a-zA-Z0-9]/', $senha)) {
        die('Erro: a senha deve possuir pelo menos um caractere especial.');
    }
}


// ========================================
// VERIFICAR SE O NOVO CPF JÁ EXISTE
// ========================================

$stmt = $conn->prepare(
    "SELECT cpf FROM usuarios WHERE cpf = ? AND cpf <> ?"
);

if (!$stmt) {
    die('Erro ao verificar o CPF: ' . $conn->error);
}

$stmt->bind_param('ss', $cpf, $cpfAnterior);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $stmt->close();
    die('Esse CPF já está cadastrado para outro usuário.');
}

$stmt->close();


// ========================================
// ATUALIZAR O USUÁRIO
// ========================================

if ($senha !== '') {
    $sql = "UPDATE usuarios SET cpf = ?, senha = ?, nome = ? WHERE cpf = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die('Falha no SQL: ' . $conn->error);
    }

    $stmt->bind_param("ssss", $cpf, $senha, $nome, $cpfAnterior);
} else {
    $sql = "UPDATE usuarios SET cpf = ?, nome = ? WHERE cpf = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die('Falha no SQL: ' . $conn->error);
    }

    $stmt->bind_param("sss", $cpf, $nome, $cpfAnterior);
}

// A partir do PHP 8.1, o mysqli lança uma exceção (mysqli_sql_exception)
// quando o execute() falha, em vez de retornar false.
try {
    $stmt->execute();
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
        die('Esse CPF já está cadastrado para outro usuário.');
    }

    die('Erro ao atualizar usuário: ' . $e->getMessage());
}

if ($_SESSION['cpf'] === $cpfAnterior) {
    $_SESSION['cpf'] = $cpf;
    $_SESSION['nome'] = $nome;

    if ($senha !== '') {
        $_SESSION['senha'] = $senha;
    }
}

header('Location: principal.php');
exit;
?>
