<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="desingLogin.css">
    <title>Cadastro</title>
</head>
<body>
<header>
    <h2>Cadastro</h2>
</header>
<div class="container">
    <div id="logo">
        <h1>Cadastro de Usuário</h1>
    </div>
    <div id="formulario">
        <form method="post" action="sistemaCadastro.php" onsubmit="return validarFormularioUsuario(event)">
            <label for="nome">NOME</label>
            <input id="nome" type="text" name="nome" maxlength="100" required>
            <label for="cpf">CPF</label>
            <input id="cpf" type="text" name="cpf" maxlength="11" required>
            <label for="senha">SENHA</label>
            <input id="senha" type="password" name="senha" maxlength="50" required>
            <input type="submit" value="CADASTRAR">
        </form>
        <h3><a href="index.php">Login</a></h3>
    </div>
</div>

<script>

// ========================================
// VALIDAR CPF
// ========================================

function validarCPF(cpf) {

    cpf = cpf.replace(/\D/g, "");

    if (cpf.length !== 11) {
        return false;
    }

    // Rejeitar CPFs com todos os números iguais
    if (/^(\d)\1{10}$/.test(cpf)) {
        return false;
    }

    // Calcular primeiro dígito verificador
    let soma = 0;

    for (let i = 0; i < 9; i++) {
        soma += Number(cpf[i]) * (10 - i);
    }

    let resto = soma % 11;
    let digito1 = resto < 2 ? 0 : 11 - resto;

    if (Number(cpf[9]) !== digito1) {
        return false;
    }

    // Calcular segundo dígito verificador
    soma = 0;

    for (let i = 0; i < 10; i++) {
        soma += Number(cpf[i]) * (11 - i);
    }

    resto = soma % 11;
    let digito2 = resto < 2 ? 0 : 11 - resto;

    return Number(cpf[10]) === digito2;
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

    if (nome === '' || cpf === '' || senha === '') {

        alert(
            'ATENÇÃO!\n\n' +
            'O nome, o CPF e a senha são obrigatórios.\n\n' +
            'Exemplo:\n' +
            'Nome: João Gabriel\n' +
            'CPF: 52998224725'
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

    // Enviar o CPF somente com números
    campoCpf.value = cpf;


    // ========================================
    // VALIDAR REGRAS DA SENHA
    // ========================================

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


    // ========================================
    // FORMULÁRIO APROVADO
    // ========================================

    return true;
}

</script>

</body>
</html>
