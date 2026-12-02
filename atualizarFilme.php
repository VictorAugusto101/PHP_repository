<?php
session_start();

if (!isset($_SESSION['cpf'])) {
    header('Location: index.php');
    exit;
}

include("conexao.php");

$id = filter_var($_GET['filme'] ?? '', FILTER_VALIDATE_INT);

if ($id === false) {
    die("Filme não informado.");
}

$stmt = $conn->prepare("SELECT filme, nome, ano, genero FROM filmes WHERE filme = ?");

if (!$stmt) {
    die("Falha ao preparar o SQL: " . $conn->error);
}

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$filme = $result->fetch_assoc();

if (!$filme) {
    die("Filme não encontrado.");
}

$generos = $conn->query("SELECT genero, descricao FROM generos WHERE status = 1 ORDER BY descricao");

if (!$generos) {
    die("Erro ao consultar gêneros: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atualizar filme</title>
    <link rel="stylesheet" href="desingLogin.css">
</head>
<body>
<header>
    <h2>Atualizar filme</h2>
</header>
<div class="container">
    <div id="logo">
        <h1>Atualizar filme</h1>
    </div>
    <div id="formulario">
        <form method="post" action="salvarFilme.php" onsubmit="return validarFormularioFilme(event)">
            <input type="hidden" name="filme" value="<?= (int)$filme['filme'] ?>">

            <label for="nome">NOME</label>
            <input id="nome" type="text" name="nome" value="<?= htmlspecialchars($filme['nome']) ?>" maxlength="100" required>

            <label for="ano">ANO</label>
            <input id="ano" type="number" name="ano" value="<?= (int)$filme['ano'] ?>" min="1888" max="<?= (int)date('Y') + 1 ?>" required>

            <label for="genero">Gênero do filme:</label>
            <select name="genero" id="genero" required>
                <option value="" disabled>Selecione...</option>
                <?php while ($g = $generos->fetch_assoc()): ?>
                    <option value="<?= (int)$g['genero'] ?>"
                        <?= (int)$filme['genero'] === (int)$g['genero'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($g['descricao']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="submit" value="UPDATE">
        </form>
        <h3><a href="cadastroFilmes.php">Voltar</a></h3>
    </div>
</div>

<script>
    // ========================================
    // VALIDAR FORMULÁRIO DE FILME
    // ========================================

    function validarFormularioFilme(event) {

        const formulario = event.currentTarget;

        const campoNome = formulario.querySelector('[name="nome"]');
        const campoAno = formulario.querySelector('[name="ano"]');
        const campoGenero = formulario.querySelector('[name="genero"]');

        const nome = campoNome.value.trim();
        const ano = campoAno.value.trim();
        const genero = campoGenero.value;

        const anoMinimo = 1888;
        const anoMaximo = new Date().getFullYear() + 1;

        // Campos obrigatórios
        if (nome === '' || ano === '' || genero === '') {

            alert(
                'ATENÇÃO!\n\n' +
                'Preencha o nome, o ano e selecione o gênero do filme.'
            );

            event.preventDefault();
            return false;
        }

        // Nome: tamanho mínimo e máximo
        if (nome.length < 2 || nome.length > 100) {

            alert(
                'NOME INVÁLIDO!\n\n' +
                'O nome do filme deve ter entre 2 e 100 caracteres.'
            );

            event.preventDefault();
            return false;
        }

        // Ano: somente números e dentro do intervalo válido
        if (!/^[0-9]+$/.test(ano) || Number(ano) < anoMinimo || Number(ano) > anoMaximo) {

            alert(
                'ANO INVÁLIDO!\n\n' +
                'Informe um ano entre ' + anoMinimo + ' e ' + anoMaximo + '.\n\n' +
                'Exemplo: 1994'
            );

            event.preventDefault();
            return false;
        }

        // Enviar o nome já sem espaços nas pontas
        campoNome.value = nome;

        return true;
    }
</script>

</body>
</html>