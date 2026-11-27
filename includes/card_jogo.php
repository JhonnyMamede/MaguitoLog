<?php
$classe = $STATUS_CLASSE[$j['status']] ?? '';
$isPlatinado = ($j['status'] === 'platinado'); //guarda true ou false pra saber se o jogo é platinado ou não
$nomeStatus = $STATUS[$j['status']] ?? $j['status'];
$nomePlat = !empty($j['plataforma']) ? $j['plataforma'] : 'Sem plataforma'; // se o jogo não tiver plataforma coloca Sem plataforma 
?>
<div class="col-6 col-md-4 col-xl-3 mb-4 jogo-item" data-titulo="<?= e(mb_strtolower($j['titulo'])) ?>">
  <a class="jogo-card <?= $isPlatinado ? 'card-platinado' : '' ?>" href="detalhes.php?id=<?= (int)$j['id'] ?>"> <!--brilho para jogos platinados-->
    <div class="jogo-capa">
      <span class="inicial"><?= e(mb_strtoupper(mb_substr($j['titulo'], 0, 1))) ?></span><!--pega a primeira letra e estiliza no fundo-->
      <?php if (!empty($j['capa_url'])): ?>
        <img src="<?= e($j['capa_url']) ?>" alt="Capa de <?= e($j['titulo']) ?>" loading="lazy" onerror="this.remove();"> <!--se tiver capa coloca por cima-->
      <?php endif; ?>
    </div>
    <div class="jogo-info">
      <h3><?= e($j['titulo']) ?></h3>
      <p><?= e($nomePlat) ?><?= $j['nota'] !== null ? ' - nota ' . e(number_format((float)$j['nota'], 1, ',', '')) : '' ?> - <?= e($nomeStatus) ?></p>
    </div>
  </a>
</div>
