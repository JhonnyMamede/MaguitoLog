<?php
require_once 'includes/conexao.php';
require_once 'includes/funcoes.php';
include 'includes/header.php';

$erros = [];
$plataformas = buscar_plataformas($con, $usuario_id);

$d = [
    'titulo' => '',
    'genero' => '',
    'ano' => '',
    'capa_url' => '',
    'status' => 'quero_jogar',
    'nota' => '',
    'horas_jogadas' => '',
    'comentarios' => '',
    'plataforma_id' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = [
        'titulo' => trim($_POST['titulo'] ?? ''),
        'genero' => trim($_POST['genero'] ?? ''),
        'ano' => trim($_POST['ano'] ?? ''),
        'capa_url' => trim($_POST['capa_url'] ?? ''),
        'status' => trim($_POST['status'] ?? 'quero_jogar'),
        'nota' => trim($_POST['nota'] ?? ''),
        'horas_jogadas' => trim($_POST['horas_jogadas'] ?? ''),
        'comentarios' => trim($_POST['comentarios'] ?? ''),
        'plataforma_id' => (int)($_POST['plataforma_id'] ?? 0)
    ];

    if ($d['titulo'] === '') {
        $erros[] = 'O título do jogo é obrigatório.';
    }

    if (empty($erros)) {
        $genVal = ($d['genero'] !== '') ? $d['genero'] : null;
        $anoVal = ($d['ano'] !== '') ? (int)$d['ano'] : null;
        $capaVal = ($d['capa_url'] !== '') ? $d['capa_url'] : null;
        $notaVal = ($d['nota'] !== '') ? (float)str_replace(',', '.', $d['nota']) : null;
        $horasVal = ($d['horas_jogadas'] !== '') ? (int)$d['horas_jogadas'] : 0;
        $comVal = ($d['comentarios'] !== '') ? $d['comentarios'] : null;
        $platVal = ($d['plataforma_id'] !== 0) ? $d['plataforma_id'] : null;

        // Query utilizando 'comentarios' (plural) e incluindo o usuario_id
        $stmt = mysqli_prepare($con, "INSERT INTO jogo (titulo, genero, ano, capa_url, status, nota, horas_jogadas, comentarios, plataforma_id, usuario_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        // 10 parâmetros exatos: ssissdisii
        mysqli_stmt_bind_param($stmt, "ssissdisii", 
            $d['titulo'], $genVal, $anoVal, $capaVal, $d['status'], 
            $notaVal, $horasVal, $comVal, $platVal, $usuario_id
        );

        try {
            mysqli_stmt_execute($stmt);
            flash('success', 'Jogo cadastrado com sucesso!');
            redirecionar('listar.php');
        } catch (mysqli_sql_exception $ex) {
            $erros[] = 'Não foi possível cadastrar o jogo. Tente novamente.';
        }
    }
}

$titulo_pagina = 'Adicionar Jogo';
$pagina = 'cadastrar';
?>

<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="painel">
      <h1 class="mb-4">Adicionar Jogo</h1>

      <?php foreach ($erros as $erro): ?>
        <div class="alert alert-danger"><?= e($erro) ?></div>
      <?php endforeach; ?>

      <form method="post">
        <div class="form-group">
          <label for="titulo">Título *</label>
          <input type="text" class="form-control" id="titulo" name="titulo" maxlength="150" required value="<?= e($d['titulo']) ?>">
        </div>

        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="plataforma_id">Plataforma</label>
            <select class="custom-select" id="plataforma_id" name="plataforma_id">
              <option value="">Selecione...</option>
              <?php foreach ($plataformas as $p): ?>
                <option value="<?= (int)$p['id'] ?>" <?= (isset($d['plataforma_id']) && $d['plataforma_id'] == $p['id']) ? 'selected' : '' ?>>
                  <?= e($p['nome']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group col-md-6">
            <label for="genero">Género</label>
            <input type="text" class="form-control" id="genero" name="genero" maxlength="80" value="<?= e($d['genero']) ?>">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-4">
            <label for="status">Estado</label>
            <select class="custom-select" id="status" name="status">
              <?php foreach ($STATUS as $chave => $texto): ?>
                <option value="<?= e($chave) ?>" <?= (isset($d['status']) && $d['status'] === $chave) ? 'selected' : '' ?>>
                  <?= e($texto) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group col-md-4">
            <label for="nota">Nota (0 a 10)</label>
            <input type="number" step="0.1" min="0" max="10" class="form-control" id="nota" name="nota" value="<?= e($d['nota']) ?>">
          </div>

          <div class="form-group col-md-4">
            <label for="horas_jogadas">Horas Jogadas</label>
            <input type="number" min="0" class="form-control" id="horas_jogadas" name="horas_jogadas" value="<?= e($d['horas_jogadas']) ?>">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="ano">Ano de Lançamento</label>
            <input type="number" min="1970" max="2100" class="form-control" id="ano" name="ano" value="<?= e($d['ano']) ?>">
          </div>

          <div class="form-group col-md-6">
            <label for="capa_url">URL da Capa (Imagem)</label>
            <input type="url" class="form-control" id="capa_url" name="capa_url" placeholder="https://..." value="<?= e($d['capa_url']) ?>">
          </div>
        </div>

        <div class="form-group">
          <label for="comentarios">Comentários / Notas Pessoais</label>
          <textarea class="form-control" id="comentarios" name="comentarios" rows="3"><?= e($d['comentarios']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-gv">Cadastrar Jogo</button>
        <a href="listar.php" class="btn btn-link text-muted">Cancelar</a>
      </form>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
