<?php
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($nome !== '' && $senha !== '') {
        $stmt = mysqli_prepare($con, "SELECT id, nome, senha FROM usuario WHERE nome = ?");
        mysqli_stmt_bind_param($stmt, "s", $nome);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        
        if ($usuario = mysqli_fetch_assoc($res)) {
            if (password_verify($senha, $usuario['senha'])) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_logado'] = true;
                redirecionar('index.php');
            } else {
                $erro = 'Senha incorreta.';
            }
        } else {
            $erro = 'Usuário não encontrado.';
        }
    } else {
        $erro = 'Preencha todos os campos.';
    }
}

$titulo_pagina = 'Entrar';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar - MaguitoLog</title>
    <link rel="icon" type="image/png" href="img/logo-favicon.png">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="container" style="max-width: 400px;">
        <div class="text-center mb-4">
            <h1 class="h3 font-weight-bold" style="color: var(--destaque);">MaguitoLog</h1>
            <p class="text-muted">Acesse a sua estante de jogos</p>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label for="nome">Nome de usuário</label>
                <input type="text" class="form-control" id="nome" name="nome" maxlength="10" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" class="form-control" id="senha" name="senha" maxlength="20" required>
            </div>
            <button type="submit" class="btn btn-gv btn-block mb-3">Entrar</button>
            <div class="text-center">
                <span class="text-muted">Não tem uma conta?</span> <a href="registrar.php">Cadastre-se</a>
            </div>
        </form>
    </div>
</body>
</html>
