<?php
// detalhes.php - mostra todos os dados de um jogo (READ de um registro)
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

$id = (int)($_GET['id'] ?? 0);
$res = mysqli_query($con, "SELECT j.*, p.nome AS plataforma
                           FROM jogo j LEFT JOIN plataforma p ON p.id = j.plataforma_id
                           WHERE j.id = " . $id);
$j = mysqli_fetch_assoc($res);

if (!$j) {
    flash('warning', 'Jogo não encontrado.');
    redirecionar('listar.php');
}

$titulo_pagina = $j['titulo'];
$pagina = 'listar';
include 'includes/header.php';
?>

<a href="listar.php" class="voltar">Voltar</a>

<div class="row mt-3">
  <div class="col-md-4 mb-4">
    <div class="jogo-capa jogo-capa-grande">
      <span class="inicial"><?= e(mb_strtoupper(mb_substr($j['titulo'], 0, 1))) ?></span>
      <?php if (!empty($j['capa_url'])): ?>
        <img src="<?= e($j['capa_url']) ?>" alt="Capa de <?= e($j['titulo']) ?>" onerror="this.remove();">
      <?php endif; ?>
    </div>
  </div>

  <div class="col-md-8">
    <span class="selo-inline <?= $STATUS_CLASSE[$j['status']] ?>"><?= e($STATUS[$j['status']]) ?></span>
    <h1 class="mt-2"><?= e($j['titulo']) ?></h1>

    <dl class="row dados">
      <dt class="col-sm-4">Plataforma</dt><dd class="col-sm-8"><?= e($j['plataforma']) ?></dd>
      <dt class="col-sm-4">Gênero</dt><dd class="col-sm-8"><?= $j['genero'] ? e($j['genero']) : '-' ?></dd>
      <dt class="col-sm-4">Ano de lançamento</dt><dd class="col-sm-8"><?= $j['ano'] ? (int)$j['ano'] : '-' ?></dd>
      <dt class="col-sm-4">Nota</dt><dd class="col-sm-8"><?= $j['nota'] !== null ? e(number_format((float)$j['nota'], 1, ',', '')) . ' / 10' : 'sem nota' ?></dd>
      <dt class="col-sm-4">Horas jogadas</dt><dd class="col-sm-8"><?= (int)$j['horas_jogadas'] ?> h</dd>
      <dt class="col-sm-4">Cadastrado em</dt><dd class="col-sm-8"><?= e(date('d/m/Y', strtotime($j['criado_em']))) ?></dd>
    </dl>

    <?php if (!empty($j['comentarios'])): ?>
      <div class="painel mb-4">
        <h2 class="h6">Comentário</h2>
        <p class="mb-0"><?= nl2br(e($j['comentarios'])) ?></p>
      </div>
    <?php endif; ?>

    <a href="editar.php?id=<?= (int)$j['id'] ?>" class="btn btn-gv">Editar</a>
    <a href="excluir.php?id=<?= (int)$j['id'] ?>" class="btn btn-outline-danger">Excluir</a>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
