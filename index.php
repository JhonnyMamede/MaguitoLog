<?php
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';

$usuario_id = exigir_login();

$stmt = mysqli_prepare($con, "SELECT COUNT(*) AS total, AVG(nota) AS media, COALESCE(SUM(horas_jogadas), 0) AS horas FROM jogo WHERE usuario_id = ?");
mysqli_stmt_bind_param($stmt, "i", $usuario_id);
mysqli_stmt_execute($stmt);
$resumo = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$total = (int)$resumo['total'];

$contagem = ['quero_jogar' => 0, 'jogando' => 0, 'zerado' => 0, 'platinado' => 0, 'abandonado' => 0];
$stmtStatus = mysqli_prepare($con, "SELECT status, COUNT(*) AS qtd FROM jogo WHERE usuario_id = ? GROUP BY status");
mysqli_stmt_bind_param($stmtStatus, "i", $usuario_id);
mysqli_stmt_execute($stmtStatus);
$resStatus = mysqli_stmt_get_result($stmtStatus);
while ($linha = mysqli_fetch_assoc($resStatus)) {
    $contagem[$linha['status']] = (int)$linha['qtd'];
}

$stmtUltimos = mysqli_prepare($con, "SELECT j.*, p.nome AS plataforma
                                     FROM jogo j
                                     LEFT JOIN plataforma p ON p.id = j.plataforma_id
                                     WHERE j.usuario_id = ?
                                     ORDER BY j.id DESC LIMIT 4");
mysqli_stmt_bind_param($stmtUltimos, "i", $usuario_id);
mysqli_stmt_execute($stmtUltimos);
$ultimos = todas_linhas(mysqli_stmt_get_result($stmtUltimos));

$titulo_pagina = 'Início';
$pagina = 'home';
include 'includes/header.php';
?>

<section class="mb-5">
    <h2 class="secao-titulo mb-4">Como está sua estante</h2>

    <div class="row">
        <?php foreach ($STATUS as $chave => $texto): ?>
        <div class="col-6 col-md mb-3">
            <div class="estante-item <?= $chave === 'platinado' ? 'st-platinado' : '' ?>">
                <span class="numero-grande"><?= $contagem[$chave] ?></span>
                <span class="rotulo-texto"><?= e($texto) ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="estante-resumo mt-4">
        <span><?= $total ?> jogo(s) no total</span>
        <span class="separador"> - </span>
        <span><?= (int)$resumo['horas'] ?> hora(s) jogadas</span>
        <span class="separador"> - </span>
        <span>nota média <?= e(number_format((float)$resumo['media'], 1, ',', '')) ?></span>
    </div>
</section>

<section>
  <h2 class="secao-titulo mb-3">Adicionados recentemente</h2>
  <?php if (empty($ultimos)): ?>
    <div class="vazio">
      <p class="mb-2">Sua estante ainda está vazia.</p>
      <a href="cadastrar.php" class="btn btn-gv btn-sm">Adicionar primeiro jogo</a>
    </div>
  <?php else: ?>
    <div class="row">
      <?php foreach ($ultimos as $j) { include 'includes/card_jogo.php'; } ?>
    </div>
  <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
