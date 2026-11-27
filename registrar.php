<?php
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

if (!empty($_SESSION['usuario_logado']) && !empty($_SESSION['usuario_id'])) {
    redirecionar('index.php');
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validar_csrf(); //verifica o token CSRF

    $nome = trim($_POST['nome'] ?? ''); // verifica se tem alguém com o mesmo nome
    $senha = $_POST['senha'] ?? '';

    if ($nome !== '' && $senha !== '') {
        if (mb_strlen($nome) > 50) {
            $erro = 'O nome de usuário deve ter no máximo 50 caracteres.';
        } elseif (mb_strlen($senha) < 4 || mb_strlen($senha) > 100) {
            $erro = 'A senha deve ter entre 4 e 100 caracteres.';
        } else {
            $stmt = mysqli_prepare($con, "SELECT id FROM usuario WHERE nome = ?");
            mysqli_stmt_bind_param($stmt, "s", $nome);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {
                $erro = 'Este nome de usuário já está em uso. Escolha outro.';
            } else {
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT); // aplica o algoritmo que seleciona um código para cada senha (único)
                $stmtInsert = mysqli_prepare($con, "INSERT INTO usuario (nome, senha) VALUES (?, ?)");
                mysqli_stmt_bind_param($stmtInsert, "ss", $nome, $senhaHash);

                try {
                    mysqli_stmt_execute($stmtInsert);
                    flash('success', 'Conta criada com sucesso! Faça login.');
                    redirecionar('login.php');
                } catch (mysqli_sql_exception $ex) {
                    if ($ex->getCode() === 1062) {
                        $erro = 'Este nome de usuário já está em uso. Escolha outro.';
                    } else {
                        $erro = 'Erro ao criar a conta. Tente novamente.';
                    }
                }
            }
        }
    } else {
        $erro = 'Preencha todos os campos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta | MaguitoLog</title>
    <link rel="icon" type="image/png" href="img/logo-favicon.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="container" style="max-width: 400px;">
        <div class="text-center mb-4">
            <img src="img/logo.png" alt="Logo MaguitoLog" style="height: 52px; margin-bottom: 10px;">
            <h1 class="h3 font-weight-bold" style="color: var(--destaque);">MaguitoLog</h1>
            <p class="text-muted">Crie sua conta para gerenciar sua estante</p>
        </div>

        <?php mostrar_flash(); ?>

        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <?= campo_csrf() ?>
            <div class="form-group">
                <label for="nome">Nome de usuário</label>
                <input type="text" class="form-control" id="nome" name="nome" maxlength="50" required autocomplete="username" placeholder="Ex: joao">
            </div>
            <div class="form-group">
                <label for="senha">Senha <span class="text-muted" style="font-size: 0.8rem;">(mín. 4 caracteres)</span></label>
                <input type="password" class="form-control" id="senha" name="senha" minlength="4" maxlength="100" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-gv btn-block mb-3">Registrar</button>
            <div class="text-center">
                <span class="text-muted">Já tem uma conta?</span> <a href="login.php">Faça login</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
</body>
</html>
