<?php
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

$usuario_id = exigir_login();

$busca  = trim($_GET['busca'] ?? '');
$status = $_GET['status'] ?? '';
$plat   = (int)($_GET['plataforma'] ?? 0);

$where = ["j.usuario_id = ?"];
$params = [$usuario_id];
$types = "i";

if ($busca !== '') {
    $where[] = "j.titulo LIKE ?";
    $params[] = "%" . $busca . "%";
    $types .= "s";
}
if (isset($STATUS[$status])) {
    $where[] = "j.status = ?";
    $params[] = $status;
    $types .= "s";
}
if ($plat > 0) {
    $where[] = "j.plataforma_id = ?";
    $params[] = $plat;
    $types .= "i";
}

$sql = "SELECT j.*, p.nome AS plataforma
        FROM jogo j
        LEFT JOIN plataforma p ON p.id = j.plataforma_id
        WHERE " . implode(" AND ", $where) . "
        ORDER BY j.titulo";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$jogos = todas_linhas(mysqli_stmt_get_result($stmt));

$plataformas = buscar_plataformas($con, $usuario_id);
$filtrando = ($busca !== '' || isset($STATUS[$status]) || $plat > 0);

$titulo_pagina = 'Meus jogos';
$pagina = 'listar';
include 'includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
  <h1 class="mb-2">Meus jogos</h1>
  <a href="cadastrar.php" class="btn btn-gv mb-2">Adicionar jogo</a>
</div>

<form method="get" class="painel filtros mb-4">
  <div class="form-row">
    <div class="form-group col-md-5">
      <label for="busca">Título</label>
      <input type="text" class="form-control" id="busca" name="busca" value="<?= e($busca) ?>"
             placeholder="Digite para filtrar" onkeyup="filtrarCards()">
    </div>
    <div class="form-group col-md-3">
      <label for="status">Status</label>
      <select class="custom-select" id="status" name="status" onchange="this.form.submit()">
        <option value="">Todos</option>
        <?php foreach ($STATUS as $valor => $texto): ?>
          <option value="<?= e($valor) ?>" <?= $status === $valor ? 'selected' : '' ?>><?= e($texto) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group col-md-3">
      <label for="plataforma">Plataforma</label>
      <select class="custom-select" id="plataforma" name="plataforma" onchange="this.form.submit()">
        <option value="0">Todas</option>
        <?php foreach ($plataformas as $p): ?>
          <option value="<?= (int)$p['id'] ?>" <?= $plat === (int)$p['id'] ? 'selected' : '' ?>><?= e($p['nome']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group col-md-1 d-flex align-items-end">
      <button type="submit" class="btn btn-outline-light btn-block">Buscar</button>
    </div>
  </div>
  <?php if ($filtrando): ?>
    <a href="listar.php">Limpar filtros</a>
  <?php endif; ?>
</form>

<p class="text-muted"><?= count($jogos) ?> jogo(s) encontrado(s)</p>
<div class="row" id="lista-jogos">
  <?php foreach ($jogos as $j) { include 'includes/card_jogo.php'; } ?>
</div>
<div id="sem-resultado" class="vazio" style="<?= count($jogos) === 0 ? '' : 'display:none;' ?>">
  <p class="mb-0">Nenhum jogo encontrado.</p>
</div>

<?php include 'includes/footer.php'; ?>
