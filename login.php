<?php
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

if (!empty($_SESSION['usuario_logado']) && !empty($_SESSION['usuario_id'])) { // se a pessoa já estiver logada e tentar abrir o login.php, é direcionada ao index.php
    redirecionar('index.php');
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // só roda quando o usuário clica no botão "Entrar" do formulário HTML lá de baixo
    validar_csrf(); // confere o código pra evitar que receba outros dados do próprio navegador

    $nome = trim($_POST['nome'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($nome !== '' && $senha !== '') {
        $stmt = mysqli_prepare($con, "SELECT id, nome, senha FROM usuario WHERE nome = ?"); //aqui é evitado o sql injection (preenche o ? ao invés de concatenar diretamente o que o usuário digitou)
        mysqli_stmt_bind_param($stmt, "s", $nome);
        mysqli_stmt_execute($stmt);
        $usuario = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if ($usuario && password_verify($senha, $usuario['senha'])) { // pega a senha, aplica a mesma coisa do hash e confere com o $usuario['senha']
            session_regenerate_id(true); // evita entrar sempre com o mesmo cookie de sessão (aumenta a segurança)
            $_SESSION['usuario_id'] = (int)$usuario['id']; //salva id, nome e o aviso de usuario logado = true
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_logado'] = true;
            redirecionar('index.php'); //redireciona para index.php
        } else {
            $erro = 'Usuário ou senha inválidos.';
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
    <title>Entrar | MaguitoLog</title>
    <link rel="icon" type="image/png" href="img/logo-favicon.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="container" style="max-width: 400px;">
        <div class="text-center mb-4">
            <img src="img/logo.png" alt="Logo MaguitoLog" style="height: 52px; margin-bottom: 10px;">
            <h1 class="h3 font-weight-bold" style="color: var(--destaque);">MaguitoLog</h1>
            <p class="text-muted">Acesse a sua estante de jogos</p>
        </div>

        <?php mostrar_flash(); ?>

        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= e($erro) ?></div>
        <?php endif; ?>

        <form method="post">
            <?= campo_csrf() ?>
            <div class="form-group">
                <label for="nome">Nome de usuário</label>
                <input type="text" class="form-control" id="nome" name="nome" maxlength="50" required autocomplete="username">
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" class="form-control" id="senha" name="senha" maxlength="100" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-gv btn-block mb-3">Entrar</button>
            <div class="text-center">
                <span class="text-muted">Não tem uma conta?</span> <a href="registrar.php">Cadastre-se</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
</body>
</html>
