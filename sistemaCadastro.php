<?php
include("conexao.php");

$cpf   = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
$senha = $_POST['senha'] ?? '';
$nome  = trim($_POST['nome'] ?? '');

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

if ($cpf === '' || $senha === '' || $nome === '') {
    die('Erro: nenhum campo pode ficar vazio.');
}


// ========================================
// VALIDAR CPF
// ========================================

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
// VALIDAR SENHA
// ========================================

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


$sql = "INSERT INTO usuarios (nome, cpf, senha) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die('Falha no SQL: ' . $conn->error);
}

$stmt->bind_param("sss", $nome, $cpf, $senha);

// A partir do PHP 8.1, o mysqli lança uma exceção (mysqli_sql_exception)
// quando o execute() falha, em vez de retornar false. Por isso o erro
// de CPF duplicado precisa ser capturado com try/catch.
try {
    $stmt->execute();
    header('Location: index.php');
    exit;
} catch (mysqli_sql_exception $e) {
    // Verificar CPF duplicado (chave primária/única)
    if ($e->getCode() === 1062) {
        die('Já existe um usuário cadastrado com esse CPF.');
    }

    die('Erro ao cadastrar usuário: ' . $e->getMessage());
}
?>
