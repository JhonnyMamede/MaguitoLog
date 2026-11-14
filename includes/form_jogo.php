<?php
// Formulário usado por cadastrar.php e editar.php.
// Espera: $d (dados atuais), $plataformas (lista), $rotulo_botao (texto do botão).
?>
<div id="erros-js" class="alert alert-danger" style="display:none;" role="alert"></div>

<form method="post" id="form-jogo">
  <div class="form-row">
    <div class="form-group col-md-8">
      <label for="titulo">Título *</label>
      <input type="text" class="form-control" id="titulo" name="titulo" maxlength="120" value="<?= e($d['titulo']) ?>">
    </div>
    <div class="form-group col-md-4">
      <label for="plataforma_id">Plataforma *</label>
      <select class="custom-select" id="plataforma_id" name="plataforma_id">
        <option value="">Escolha...</option>
        <?php foreach ($plataformas as $p): ?>
          <option value="<?= (int)$p['id'] ?>" <?= (int)$d['plataforma_id'] === (int)$p['id'] ? 'selected' : '' ?>><?= e($p['nome']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group col-md-4">
      <label for="genero">Gênero</label>
      <input type="text" class="form-control" id="genero" name="genero" maxlength="50" placeholder="Ex.: RPG, Aventura" value="<?= e($d['genero']) ?>">
    </div>
    <div class="form-group col-md-4">
      <label for="ano">Ano de lançamento</label>
      <input type="text" inputmode="numeric" class="form-control" id="ano" name="ano" placeholder="Ex.: 2023" value="<?= e($d['ano']) ?>">
    </div>
    <div class="form-group col-md-4">
      <label for="status">Status *</label>
      <select class="custom-select" id="status" name="status">
        <?php foreach ($STATUS as $valor => $texto): ?>
          <option value="<?= e($valor) ?>" <?= $d['status'] === $valor ? 'selected' : '' ?>><?= e($texto) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <div class="form-row">
    <div class="form-group col-md-6">
      <label for="nota">Nota </label>
      <input type="text" inputmode="decimal" class="form-control" id="nota" name="nota" placeholder="0 a 10" value="<?= e($d['nota']) ?>">
    </div>
    <div class="form-group col-md-6">
      <label for="horas_jogadas">Horas jogadas</label>
      <input type="text" inputmode="numeric" class="form-control" id="horas_jogadas" name="horas_jogadas" value="<?= e($d['horas_jogadas']) ?>">
    </div>
  </div>

  <div class="form-group">
    <label for="capa_url">Link da capa (endereço de uma imagem)</label>
    <input type="text" class="form-control" id="capa_url" name="capa_url" maxlength="255"
           placeholder="https://..." value="<?= e($d['capa_url']) ?>" onblur="previaCapa()">
    <img id="previa-capa" class="previa-capa" alt="Prévia da capa" style="display:none;">
  </div>

  <div class="form-group">
    <label for="comentario">Comentário</label>
    <textarea class="form-control" id="comentario" name="comentario" rows="3"
              placeholder="O que você achou? Em que parte parou?"><?= e($d['comentario']) ?></textarea>
  </div>

  <button type="submit" class="btn btn-gv" onclick="return validarJogo()"><?= e($rotulo_botao) ?></button>
  <a href="listar.php" class="btn btn-outline-secondary">Cancelar</a>
</form>
