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





if ($cpf === '' || $nome === '' || $cpfAnterior === '') {
    die('Erro: nenhum campo obrigatório pode ficar vazio.');
}



if (!ctype_digit($cpfAnterior) || strlen($cpfAnterior) !== 11) {
    die('Erro: o CPF atual é inválido.');
}

if (!validarCPF($cpf)) {
    die('Erro: informe um CPF válido.');
}




if (strlen($cpf) > 11 || mb_strlen($nome) > 100 || strlen($senha) > 50) {
    die('Erro: um dos campos excede o limite permitido.');
}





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

if (!$stmt->execute()) {
    die('Erro ao atualizar usuário: ' . $stmt->error);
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
