<?php
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($nome !== '' && $senha !== '') {
        if (mb_strlen($nome) > 10) {
            $erro = 'O nome de usuário deve ter no máximo 10 caracteres.';
        } elseif (mb_strlen($senha) > 20) {
            $erro = 'A senha deve ter no máximo 20 caracteres.';
        } else {
            $stmt = mysqli_prepare($con, "SELECT id FROM usuario WHERE nome = ?");
            mysqli_stmt_bind_param($stmt, "s", $nome);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {
                $erro = 'Este nome de usuário já está em uso. Escolha outro.';
            } else {
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
                $stmtInsert = mysqli_prepare($con, "INSERT INTO usuario (nome, senha) VALUES (?, ?)");
                mysqli_stmt_bind_param($stmtInsert, "ss", $nome, $senhaHash);
                
                if (mysqli_stmt_execute($stmtInsert)) {
                    flash('success', 'Conta criada com sucesso! Faça login.');
                    redirecionar('login.php');
                } else {
                    $erro = 'Erro ao criar a conta. Tente novamente.';
                }
            }
        }
    } else {
        $erro = 'Preencha todos os campos.';
    }
}

$titulo_pagina = 'Criar conta';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta - MaguitoLog</title>
    <link rel="icon" type="image/png" href="img/logo-favicon.png">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="container" style="max-width: 400px;">
        <div class="text-center mb-4">
            <h1 class="h3 font-weight-bold" style="color: var(--destaque);">MaguitoLog</h1>
            <p class="text-muted">Crie sua conta para gerenciar sua estante</p>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="nome">Nome de usuário <span class="text-muted" style="font-size: 0.8rem;">(máx. 10 caracteres)</span></label>
                <input type="text" class="form-control" id="nome" name="nome" maxlength="10" required autocomplete="off" placeholder="Ex: joao">
            </div>
            <div class="form-group">
                <label for="senha">Senha <span class="text-muted" style="font-size: 0.8rem;">(máx. 20 caracteres)</span></label>
                <input type="password" class="form-control" id="senha" name="senha" maxlength="20" required>
            </div>
            <button type="submit" class="btn btn-gv btn-block mb-3">Registrar</button>
            <div class="text-center">
                <span class="text-muted">Já tem uma conta?</span> <a href="login.php">Faça login</a>
            </div>
        </form>
    </div>
</body>
</html>
