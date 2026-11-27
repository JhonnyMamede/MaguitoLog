<?php
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

$usuario_id = exigir_login();
$id = (int)($_REQUEST['id'] ?? 0);

$stmt = mysqli_prepare($con, "SELECT j.*, p.nome AS plataforma
                              FROM jogo j
                              LEFT JOIN plataforma p ON p.id = j.plataforma_id
                              WHERE j.id = ? AND j.usuario_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $usuario_id);
mysqli_stmt_execute($stmt);
$j = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$j) {
    flash('warning', 'Jogo não encontrado ou sem permissão.');
    redirecionar('listar.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btExcluir'])) {
    validar_csrf();

    try {
        $stmtDel = mysqli_prepare($con, "DELETE FROM jogo WHERE id = ? AND usuario_id = ?");
        mysqli_stmt_bind_param($stmtDel, "ii", $id, $usuario_id);
        mysqli_stmt_execute($stmtDel);
        flash('success', 'Jogo "' . $j['titulo'] . '" excluído.');
    } catch (mysqli_sql_exception $ex) {
        flash('danger', 'Não foi possível excluir o jogo.');
    }
    redirecionar('listar.php');
}

$nomePlat = !empty($j['plataforma']) ? $j['plataforma'] : 'Sem plataforma';
$titulo_pagina = 'Excluir jogo';
$pagina = 'listar';
include 'includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-md-8 col-lg-6">
    <div class="painel text-center">
      <h1 class="h3">Excluir este jogo?</h1>
      <p class="mb-1"><strong><?= e($j['titulo']) ?></strong></p>
      <p class="text-muted"><?= e($nomePlat) ?> · <?= e($STATUS[$j['status']]) ?></p>
      <p>Essa ação não pode ser desfeita.</p>

      <form method="post">
        <?= campo_csrf() ?>
        <input type="hidden" name="id" value="<?= (int)$j['id'] ?>">
        <button type="submit" name="btExcluir" class="btn btn-danger">Sim, excluir</button>
        <a href="detalhes.php?id=<?= (int)$j['id'] ?>" class="btn btn-outline-secondary">Cancelar</a>
      </form>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
