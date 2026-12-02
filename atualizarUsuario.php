<?php
session_start();

if (!isset($_SESSION['cpf'])) {
    header('Location: index.php');
    exit;
}

include("conexao.php");

$cpf = $_GET['cpf'] ?? '';

if ($cpf === '') {
    header('Location: principal.php');
    exit;
}

$stmt = $conn->prepare("SELECT nome, cpf, senha FROM usuarios WHERE cpf = ?");
$stmt->bind_param("s", $cpf);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if (!$usuario) {
    die("Usuário não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar usuário</title>
    <link rel="stylesheet" href="desingLogin.css">
</head>
<body>
<header>
    <h2>Atualizar usuário</h2>
</header>
<div class="container">
    <div id="logo">
        <h1>Atualizar usuário</h1>
    </div>
    <div id="formulario">
        <form method="post" action="inserirUsuario.php" onsubmit="return validarFormularioUsuario(event)">
            <input type="hidden" name="cpfAnterior" value="<?= htmlspecialchars($usuario['cpf']) ?>">
            <label for="nome">NOME</label>
            <input id="nome" type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" maxlength="100" required>
            <label for="cpf">CPF</label>
            <input id="cpf" type="text" name="cpf" value="<?= htmlspecialchars($usuario['cpf']) ?>" maxlength="11" required>
            <label for="senha">NOVA SENHA</label>
            <input id="senha" type="password" name="senha" maxlength="50" placeholder="Deixe vazio para manter a senha">
            <input type="submit" value="UPDATE">
        </form>
        <h3><a href="principal.php">Voltar</a></h3>
    </div>
</div>

<script>

// ========================================
// VALIDAR CPF
// ========================================

// Validação simples: exige apenas 11 números, sem calcular
// os dígitos verificadores.
function validarCPF(cpf) {
    cpf = cpf.replace(/\D/g, "");
    return cpf.length === 11;
}


// ========================================
// VALIDAR FORMULÁRIO
// ========================================

function validarFormularioUsuario(event) {

    const formulario = event.currentTarget;

    const campoNome  = formulario.querySelector('[name="nome"]');
    const campoCpf   = formulario.querySelector('[name="cpf"]');
    const campoSenha = formulario.querySelector('[name="senha"]');

    const nome = campoNome.value.trim();
    let cpf = campoCpf.value.trim();
    const senha = campoSenha.value;


    // ========================================
    // VALIDAR CAMPOS OBRIGATÓRIOS
    // ========================================

    if (nome === '' || cpf === '') {

        alert(
            'ATENÇÃO!\n\n' +
            'O nome e o CPF são obrigatórios.'
        );

        event.preventDefault();
        return false;
    }


    // ========================================
    // VALIDAR CPF
    // ========================================

    cpf = cpf.replace(/\D/g, "");

    if (!validarCPF(cpf)) {

        alert(
            'CPF INVÁLIDO!\n\n' +
            'Informe um CPF válido, com 11 números.\n\n' +
            'Exemplo:\n' +
            '51784392012'
        );

        event.preventDefault();
        return false;
    }

    campoCpf.value = cpf;


    // ========================================
    // VALIDAR REGRAS DA SENHA (OPCIONAL)
    // ========================================

    // Campo vazio significa manter a senha atual.
    if (senha !== '') {

        if (senha.length < 6) {

            alert(
                'SENHA INVÁLIDA!\n\n' +
                'A senha deve possuir pelo menos 6 caracteres.\n\n' +
                'Exemplo:\n' +
                'Gabriel@123'
            );

            event.preventDefault();
            return false;
        }

        if (!/[A-Z]/.test(senha)) {

            alert(
                'SENHA INVÁLIDA!\n\n' +
                'A senha precisa ter pelo menos uma letra maiúscula.\n\n' +
                'Exemplo: G\n\n' +
                'Senha válida: Gabriel@123'
            );

            event.preventDefault();
            return false;
        }

        if (!/[a-z]/.test(senha)) {

            alert(
                'SENHA INVÁLIDA!\n\n' +
                'A senha precisa ter pelo menos uma letra minúscula.\n\n' +
                'Exemplo: a\n\n' +
                'Senha válida: Gabriel@123'
            );

            event.preventDefault();
            return false;
        }

        if (!/[0-9]/.test(senha)) {

            alert(
                'SENHA INVÁLIDA!\n\n' +
                'A senha precisa ter pelo menos um número.\n\n' +
                'Exemplo: 123\n\n' +
                'Senha válida: Gabriel@123'
            );

            event.preventDefault();
            return false;
        }

        if (!/[^a-zA-Z0-9]/.test(senha)) {

            alert(
                'SENHA INVÁLIDA!\n\n' +
                'A senha precisa ter pelo menos um caractere especial.\n\n' +
                'Exemplos: @, #, $, !, %\n\n' +
                'Senha válida: Gabriel@123'
            );

            event.preventDefault();
            return false;
        }
    }


    // ========================================
    // FORMULÁRIO APROVADO
    // ========================================

    return true;
}

</script>

</body>
</html>
