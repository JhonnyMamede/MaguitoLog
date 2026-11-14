<?php
require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/funcoes.php';

// Se o usuário não estiver logado, redireciona para o login
if (!isset($_SESSION['usuario_logado']) || !isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

$usuario_id = (int)$_SESSION['usuario_id'];
$usuario_nome = $_SESSION['usuario_nome'] ?? '';

$titulo_pagina = $titulo_pagina ?? 'MaguitoLog';
$pagina = $pagina ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title><?= e($titulo_pagina) ?> | MaguitoLog</title>

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="img/logo-favicon.png">

  <!-- Bootstrap 4 (CSS) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <!-- Fontes -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@500;600;700&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <!-- Nosso CSS -->
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark gv-nav sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="index.php"><img src="img/logo.png" alt="Logo" class="logo-site">MaguitoLog</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#menu"
            aria-controls="menu" aria-expanded="false" aria-label="Abrir menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item"><a class="nav-link <?= $pagina === 'home' ? 'active' : '' ?>" href="index.php">Início</a></li>
        <li class="nav-item"><a class="nav-link <?= $pagina === 'listar' ? 'active' : '' ?>" href="listar.php">Meus jogos</a></li>
        <li class="nav-item"><a class="nav-link <?= $pagina === 'cadastrar' ? 'active' : '' ?>" href="cadastrar.php">Adicionar jogo</a></li>
        <li class="nav-item"><a class="nav-link <?= $pagina === 'plataformas' ? 'active' : '' ?>" href="plataformas.php">Plataformas</a></li>
        <li class="nav-item"><a class="nav-link <?= $pagina === 'sobre' ? 'active' : '' ?>" href="quem_somos.php">Sobre nós</a></li>
      </ul>

      <!-- Saudação e Botão Sair -->
      <ul class="navbar-nav ml-auto align-items-center">
        <li class="nav-item mr-3 text-muted" style="font-size: 0.9rem;">
          Olá, <strong class="text-white"><?= e($usuario_nome) ?></strong>!
        </li>
        <li class="nav-item">
          <a href="logout.php" class="btn btn-sm btn-outline-danger">Sair</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<main class="container py-4">
<?php mostrar_flash(); ?>
