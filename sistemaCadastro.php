<?php
include("conexao.php");

$cpf   = preg_replace('/\D/', '', $_POST['cpf'] ?? '');
$senha = $_POST['senha'] ?? '';
$nome  = trim($_POST['nome'] ?? '');



function validarCPF($cpf)
{
    
    if (!preg_match('/^[0-9]{11}$/', $cpf)) {
        return false;
    }

   
    if (preg_match('/^(\d)\1{10}$/', $cpf)) {
        return false;
    }

   
    $soma = 0;

    for ($i = 0; $i < 9; $i++) {
        $soma += (int)$cpf[$i] * (10 - $i);
    }

    $resto = $soma % 11;
    $digito1 = ($resto < 2) ? 0 : 11 - $resto;

    if ((int)$cpf[9] !== $digito1) {
        return false;
    }


    $soma = 0;

    for ($i = 0; $i < 10; $i++) {
        $soma += (int)$cpf[$i] * (11 - $i);
    }

    $resto = $soma % 11;
    $digito2 = ($resto < 2) ? 0 : 11 - $resto;

    return (int)$cpf[10] === $digito2;
}




if ($cpf === '' || $senha === '' || $nome === '') {
    die('Erro: nenhum campo pode ficar vazio.');
}




if (!validarCPF($cpf)) {
    die('Erro: informe um CPF válido.');
}




if (strlen($cpf) > 11 || mb_strlen($nome) > 100 || strlen($senha) > 50) {
    die('Erro: um dos campos excede o limite permitido.');
}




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

if ($stmt->execute()) {
    header('Location: index.php');
    exit;
}

// Verificar CPF duplicado
if ($stmt->errno === 1062) {
    die('Já existe um usuário cadastrado com esse CPF.');
}

die('Erro ao cadastrar usuário: ' . $stmt->error);
?>
