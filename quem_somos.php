<?php
// quem_somos.php - página informativa
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';
$titulo_pagina = 'Quem somos';
$pagina = 'sobre';
include 'includes/header.php';
?>

<h1 class="mb-4">Quem somos</h1>

<div class="row">
  <div class="col-lg-8">
    <div class="mb-5">
      <h2 class="h5 text-uppercase text-muted mb-3" style="letter-spacing: 0.05em;">O projeto</h2>
      <p class="lead text-white" style="font-weight: 400;">O MaguitoLog tem como objetivo facilitar a experiencia de qualquer gamer que deseja organizar seus jogos de maneira prática e facilmente acessível.</p>
      <p class="text-muted">Trabalho da segunda avaliação da disciplina de Desenvolvimento Web, Ciência da Computação, UFF Rio das Ostras.</p>
    </div>

    <div class="mb-5">
      <h2 class="h5 text-uppercase text-muted mb-3" style="letter-spacing: 0.05em;">Nossos objetivos</h2>
      <ul class="list-unstyled text-muted" style="line-height: 2;">
        <li><span style="color: var(--destaque); margin-right: 8px;">—</span> Organizar a fila de jogos por status e plataforma.</li>
        <li><span style="color: var(--destaque); margin-right: 8px;">—</span> Guardar a opinião e a nota de cada jogo terminado.</li>
        <li><span style="color: var(--destaque); margin-right: 8px;">—</span> Mostrar, no início, um resumo de como está a estante.</li>
      </ul>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="mb-4">
      <h2 class="h5 text-uppercase text-muted mb-3" style="letter-spacing: 0.05em;">A dupla</h2>
      <p class="mb-1 text-white"><strong>João Vitor Mamede</strong></p>
      <p class="mb-0 text-white"><strong>Vitor Vargas</strong></p>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
